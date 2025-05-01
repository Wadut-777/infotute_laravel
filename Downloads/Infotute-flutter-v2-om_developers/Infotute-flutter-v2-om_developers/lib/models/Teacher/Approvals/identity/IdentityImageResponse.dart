import 'package:json_annotation/json_annotation.dart';
part 'IdentityImageResponse.g.dart';



@JsonSerializable()
class IdentityImageResponse {
  IdentityImageResponse({
      this.faceRecognitionDataDetails,});

@JsonKey(name: "face_recognition_data_details")
  List<FaceRecognitionDataDetails>? faceRecognitionDataDetails;


  factory IdentityImageResponse.fromJson(Map<String, dynamic> json) =>
      _$IdentityImageResponseFromJson(json);

  Map<String, dynamic> toJson() => _$IdentityImageResponseToJson(this);
}

@JsonSerializable()
class FaceRecognitionDataDetails {
  FaceRecognitionDataDetails({
    this.id,
    this.userName,
    this.userUniqueId,
    this.userImage,
    this.uploadedAt,
    this.approvedAt,
    this.approvedBy,
    this.designation,
    this.status,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "user_name")
  String? userName;
 @JsonKey(name: "user_unique_id")
  String? userUniqueId;
 @JsonKey(name: "user_image")
  String? userImage;
 @JsonKey(name: "uploaded_at")
  String? uploadedAt;
 @JsonKey(name: "approved_at")
  String? approvedAt;
 @JsonKey(name: "approved_by")
  ApprovedBy? approvedBy;
 @JsonKey(name: "designation")
  String? designation;
 @JsonKey(name: "status")
  String? status;

  factory FaceRecognitionDataDetails.fromJson(Map<String, dynamic> json) =>
      _$FaceRecognitionDataDetailsFromJson(json);

  Map<String, dynamic> toJson() => _$FaceRecognitionDataDetailsToJson(this);
}

@JsonSerializable()
class ApprovedBy {
  ApprovedBy({
    this.uniqueId,
    this.name,
    this.userType,
    this.photo,
    this.designation,});

 @JsonKey(name: "unique_id")
  String? uniqueId;
 @JsonKey(name: "name")
  String? name;
 @JsonKey(name: "user_type")
  String? userType;
 @JsonKey(name: "photo")
  String? photo;
 @JsonKey(name: "designation")
  String? designation;

  factory ApprovedBy.fromJson(Map<String, dynamic> json) =>
      _$ApprovedByFromJson(json);

  Map<String, dynamic> toJson() => _$ApprovedByToJson(this);
}