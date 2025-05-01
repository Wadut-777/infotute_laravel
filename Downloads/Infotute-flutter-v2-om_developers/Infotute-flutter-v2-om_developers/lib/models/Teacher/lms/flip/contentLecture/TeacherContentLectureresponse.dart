import 'package:json_annotation/json_annotation.dart';
part 'TeacherContentLectureresponse.g.dart';


@JsonSerializable()
class TeacherContentLectureResponse {
  TeacherContentLectureResponse({
      this.teacher, 
      this.subject, 
      this.chapterName, 
      this.lectureName, 
      this.lectureContents,});

  @JsonKey(name: "teacher")
  String? teacher;
  @JsonKey(name: "Subject")
  String? subject;
  @JsonKey(name: "chapter_name")
  String? chapterName;
  @JsonKey(name: "lecture_name")
  String? lectureName;
  @JsonKey(name: "lecture_contents")
  List<LectureContents>? lectureContents;

  factory TeacherContentLectureResponse.fromJson(Map<String, dynamic> json) =>
      _$TeacherContentLectureResponseFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherContentLectureResponseToJson(this);
}

@JsonSerializable()
class LectureContents {
  LectureContents({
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

  factory LectureContents.fromJson(Map<String, dynamic> json) =>
      _$LectureContentsFromJson(json);

  Map<String, dynamic> toJson() => _$LectureContentsToJson(this);

}