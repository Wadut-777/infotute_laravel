// To parse this JSON data, do
//
//     final adminDashboardResponse = adminDashboardResponseFromJson(jsonString);

import 'dart:convert';

AdminDashboardResponse adminDashboardResponseFromJson(String str) =>
    AdminDashboardResponse.fromJson(json.decode(str));

String adminDashboardResponseToJson(AdminDashboardResponse data) =>
    json.encode(data.toJson());

class AdminDashboardResponse {
  SelfDetails selfDetails;
  Revenue revenue;
  List<Attendance> attendance;
  String pushNotificationCount;
  String smsMailCount;

  AdminDashboardResponse({
    required this.selfDetails,
    required this.revenue,
    required this.attendance,
    required this.pushNotificationCount,
    required this.smsMailCount,
  });

  factory AdminDashboardResponse.fromJson(Map<String, dynamic> json) =>
      AdminDashboardResponse(
        selfDetails: SelfDetails.fromJson(json["self_details"]),
        revenue: Revenue.fromJson(json["revenue"]),
        attendance: List<Attendance>.from(
            json["attendance"].map((x) => Attendance.fromJson(x))),
        pushNotificationCount: json["push_notification_count"],
        smsMailCount: json["sms_mail_count"],
      );

  Map<String, dynamic> toJson() => {
        "self_details": selfDetails.toJson(),
        "revenue": revenue.toJson(),
        "attendance": List<dynamic>.from(attendance.map((x) => x.toJson())),
        "push_notification_count": pushNotificationCount,
        "sms_mail_count": smsMailCount,
      };
}

class Attendance {
  String total;
  String todaySPresent;
  String todaySAbsent;
  String todaySOther;
  String todaySUnassigned;

  Attendance({
    required this.total,
    required this.todaySPresent,
    required this.todaySAbsent,
    required this.todaySOther,
    required this.todaySUnassigned,
  });

  factory Attendance.fromJson(Map<String, dynamic> json) => Attendance(
        total: json["total"],
        todaySPresent: json["today's_present"],
        todaySAbsent: json["today's_absent"],
        todaySOther: json["today's_other"],
        todaySUnassigned: json["today's_unassigned"],
      );

  Map<String, dynamic> toJson() => {
        "total": total,
        "today's_present": todaySPresent,
        "today's_absent": todaySAbsent,
        "today's_other": todaySOther,
        "today's_unassigned": todaySUnassigned,
      };
}

class Revenue {
  Session session;
  Today today;

  Revenue({
    required this.session,
    required this.today,
  });

  factory Revenue.fromJson(Map<String, dynamic> json) => Revenue(
        session: Session.fromJson(json["session"]),
        today: Today.fromJson(json["today"]),
      );

  Map<String, dynamic> toJson() => {
        "session": session.toJson(),
        "today": today.toJson(),
      };
}

class Session {
  String total;
  String totalPercent;
  String paid;
  String paidPercent;
  String pending;
  String pendingPercent;
  String onlinePayment;
  String cashPayment;
  String creditCard;
  String debitCard;
  String upi;

  Session({
    required this.total,
    required this.totalPercent,
    required this.paid,
    required this.paidPercent,
    required this.pending,
    required this.pendingPercent,
    required this.onlinePayment,
    required this.cashPayment,
    required this.creditCard,
    required this.debitCard,
    required this.upi,
  });

  factory Session.fromJson(Map<String, dynamic> json) => Session(
        total: json["total"],
        totalPercent: json["total_percent"],
        paid: json["paid"],
        paidPercent: json["paid_percent"],
        pending: json["pending"],
        pendingPercent: json["pending_percent"],
        onlinePayment: json["online_payment"],
        cashPayment: json["cash_payment"],
        creditCard: json["credit_card"],
        debitCard: json["debit_card"],
        upi: json["upi"],
      );

  Map<String, dynamic> toJson() => {
        "total": total,
        "total_percent": totalPercent,
        "paid": paid,
        "paid_percent": paidPercent,
        "pending": pending,
        "pending_percent": pendingPercent,
        "online_payment": onlinePayment,
        "cash_payment": cashPayment,
        "credit_card": creditCard,
        "debit_card": debitCard,
        "upi": upi,
      };
}

class Today {
  String totalPaidAmount;
  String onlinePayment;
  String cashPayment;
  String creditCard;
  String debitCard;
  String upi;

  Today({
    required this.totalPaidAmount,
    required this.onlinePayment,
    required this.cashPayment,
    required this.creditCard,
    required this.debitCard,
    required this.upi,
  });

  factory Today.fromJson(Map<String, dynamic> json) => Today(
        totalPaidAmount: json["total_paid_amount"],
        onlinePayment: json["online_payment"],
        cashPayment: json["cash_payment"],
        creditCard: json["credit_card"],
        debitCard: json["debit_card"],
        upi: json["upi"],
      );

  Map<String, dynamic> toJson() => {
        "total_paid_amount": totalPaidAmount,
        "online_payment": onlinePayment,
        "cash_payment": cashPayment,
        "credit_card": creditCard,
        "debit_card": debitCard,
        "upi": upi,
      };
}

class SelfDetails {
  String uniqueId;
  String name;
  String email;
  String phone;
  String image;

  SelfDetails({
    required this.uniqueId,
    required this.name,
    required this.email,
    required this.phone,
    required this.image,
  });

  factory SelfDetails.fromJson(Map<String, dynamic> json) => SelfDetails(
        uniqueId: json["unique_id"],
        name: json["name"],
        email: json["email"],
        phone: json["phone"],
        image: json["image"],
      );

  Map<String, dynamic> toJson() => {
        "unique_id": uniqueId,
        "name": name,
        "email": email,
        "phone": phone,
        "image": image,
      };
}
