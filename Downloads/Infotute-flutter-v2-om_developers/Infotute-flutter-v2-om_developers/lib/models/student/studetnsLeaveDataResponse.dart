import 'dart:convert';

StudentLeaveRequestResponse studentLeaveRequestResponseFromJson(String str) =>
    StudentLeaveRequestResponse.fromJson(json.decode(str));

String studentLeaveRequestResponseToJson(StudentLeaveRequestResponse data) =>
    json.encode(data.toJson());

class StudentLeaveRequestResponse {
  List<AllListElement> allList;
  List<AllListElement> leavePendingList;
  List<AllListElement> leaveApprovedList;

  StudentLeaveRequestResponse({
    required this.allList,
    required this.leavePendingList,
    required this.leaveApprovedList,
  });

  factory StudentLeaveRequestResponse.fromJson(Map<String, dynamic> json) =>
      StudentLeaveRequestResponse(
        allList: List<AllListElement>.from(
            json["all_list"].map((x) => AllListElement.fromJson(x))),
        leavePendingList: List<AllListElement>.from(
            json["leave_pending_list"].map((x) => AllListElement.fromJson(x))),
        leaveApprovedList: List<AllListElement>.from(
            json["leave_approved_list"].map((x) => AllListElement.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "all_list": List<dynamic>.from(allList.map((x) => x.toJson())),
        "leave_pending_list":
            List<dynamic>.from(leavePendingList.map((x) => x.toJson())),
        "leave_approved_list":
            List<dynamic>.from(leaveApprovedList.map((x) => x.toJson())),
      };
}

class AllListElement {
  String id;
  String userUniqueId;
  String userName;
  String userType;
  String reason;
  String attachment;
  String dateFrom;
  String dateTill;
  String halfday;
  String status;
  Map<String,dynamic> assignedTo;

  AllListElement({
    required this.id,
    required this.userUniqueId,
    required this.userName,
    required this.userType,
    required this.reason,
    required this.attachment,
    required this.dateFrom,
    required this.dateTill,
    required this.halfday,
    required this.status,
    required this.assignedTo
  });

  factory AllListElement.fromJson(Map<String, dynamic> json) => AllListElement(
        id: json["id"],
        userUniqueId: json["user_unique_id"],
        userName: json["user_name"],
        userType: json["user_type"],
        reason: json["reason"],
        attachment: json["attachment"],
        dateFrom: json["date_from"],
        dateTill: json["date_till"],
        halfday: json["halfday"],
        status: json["status"],
        assignedTo : json["assigned_to"]
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "user_unique_id": userUniqueId,
        "user_name": userName,
        "user_type": userType,
        "reason": reason,
        "attachment": attachment,
        "date_from": dateFrom,
        // "${dateFrom.year.toString().padLeft(4, '0')}-${dateFrom.month.toString().padLeft(2, '0')}-${dateFrom.day.toString().padLeft(2, '0')}",
        "date_till": dateTill,
        // "${dateTill.year.toString().padLeft(4, '0')}-${dateTill.month.toString().padLeft(2, '0')}-${dateTill.day.toString().padLeft(2, '0')}",
        "halfday": halfday,
        "status": status,
        "assigned_to" : assignedTo
      };
}

/*enum Status { APPROVED, PENDING }

final statusValues =
    EnumValues({"approved": Status.APPROVED, "pending": Status.PENDING});

enum UserName { WADUT_MAMUN }

final userNameValues = EnumValues({"Wadut Mamun": UserName.WADUT_MAMUN});

enum UserType { STUDENT }

final userTypeValues = EnumValues({"student": UserType.STUDENT});

class EnumValues<T> {
  Map<String, T> map;
  late Map<T, String> reverseMap;

  EnumValues(this.map);

  Map<T, String> get reverse {
    reverseMap = map.map((k, v) => MapEntry(v, k));
    return reverseMap;

}
}*/
