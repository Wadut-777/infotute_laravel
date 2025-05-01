// To parse this JSON data, do
//
//     final hrmsTeacherLibraryResponse = hrmsTeacherLibraryResponseFromJson(jsonString);

import 'dart:convert';

HrmsTeacherLibraryResponse hrmsTeacherLibraryResponseFromJson(String str) =>
    HrmsTeacherLibraryResponse.fromJson(json.decode(str));

String hrmsTeacherLibraryResponseToJson(HrmsTeacherLibraryResponse data) =>
    json.encode(data.toJson());

class HrmsTeacherLibraryResponse {
  String issuedBook;
  String pendingBook;
  String returnedBook;
  String overdueBook;
  List<HrmsTeacherLibrary> all;
  dynamic pendingList;
  List<HrmsTeacherLibrary> returnedList;
  List<HrmsTeacherLibrary> overdueList;

  HrmsTeacherLibraryResponse({
    required this.issuedBook,
    required this.pendingBook,
    required this.returnedBook,
    required this.overdueBook,
    required this.all,
    required this.pendingList,
    required this.returnedList,
    required this.overdueList,
  });

  factory HrmsTeacherLibraryResponse.fromJson(Map<String, dynamic> json) =>
      HrmsTeacherLibraryResponse(
        issuedBook: json["issued_book"],
        pendingBook: json["pending_book"],
        returnedBook: json["returned_book"],
        overdueBook: json["overdue_book"],
        all: List<HrmsTeacherLibrary>.from(
            json["all"].map((x) => HrmsTeacherLibrary.fromJson(x))),
        pendingList: List<dynamic>.from(json["pending_list"].map((x) => x)),
        returnedList: List<HrmsTeacherLibrary>.from(
            json["returned_list"].map((x) => HrmsTeacherLibrary.fromJson(x))),
        overdueList: List<HrmsTeacherLibrary>.from(
            json["overdue_list"].map((x) => HrmsTeacherLibrary.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "issued_book": issuedBook,
        "pending_book": pendingBook,
        "returned_book": returnedBook,
        "overdue_book": overdueBook,
        "all": List<dynamic>.from(all.map((x) => x.toJson())),
        "pending_list": List<dynamic>.from(pendingList.map((x) => x)),
        "returned_list":
            List<dynamic>.from(returnedList.map((x) => x.toJson())),
        "overdue_list": List<dynamic>.from(overdueList.map((x) => x.toJson())),
      };
}

class HrmsTeacherLibrary {
  Id id;
  String image;
  Name name;
  Category category;
  Status status;
  String uniqueCode;
  Publisher publisher;
  Writer writer;
  DateTime issueData;
  String returnedData;
  DateTime dueReturnData;

  HrmsTeacherLibrary({
    required this.id,
    required this.image,
    required this.name,
    required this.category,
    required this.status,
    required this.uniqueCode,
    required this.publisher,
    required this.writer,
    required this.issueData,
    required this.returnedData,
    required this.dueReturnData,
  });

  factory HrmsTeacherLibrary.fromJson(Map<String, dynamic> json) =>
      HrmsTeacherLibrary(
        id: idValues.map[json["id"]]!,
        image: json["image"],
        name: nameValues.map[json["name"]]!,
        category: categoryValues.map[json["category"]]!,
        status: statusValues.map[json["status"]]!,
        uniqueCode: json["unique_code"],
        publisher: publisherValues.map[json["publisher"]]!,
        writer: writerValues.map[json["writer"]]!,
        issueData: DateTime.parse(json["issue_data"]),
        returnedData: json["returned_data"],
        dueReturnData: DateTime.parse(json["due_return_data"]),
      );

  Map<String, dynamic> toJson() => {
        "id": idValues.reverse[id],
        "image": image,
        "name": nameValues.reverse[name],
        "category": categoryValues.reverse[category],
        "status": statusValues.reverse[status],
        "unique_code": uniqueCode,
        "publisher": publisherValues.reverse[publisher],
        "writer": writerValues.reverse[writer],
        "issue_data":
            "${issueData.year.toString().padLeft(4, '0')}-${issueData.month.toString().padLeft(2, '0')}-${issueData.day.toString().padLeft(2, '0')}",
        "returned_data": returnedData,
        "due_return_data":
            "${dueReturnData.year.toString().padLeft(4, '0')}-${dueReturnData.month.toString().padLeft(2, '0')}-${dueReturnData.day.toString().padLeft(2, '0')}",
      };
}

enum Category { ENGLISH, SCIENCE_REFERENCE_BOOKS, TEXT_BOOK }

final categoryValues = EnumValues({
  "English": Category.ENGLISH,
  "SCIENCE REFERENCE BOOKS": Category.SCIENCE_REFERENCE_BOOKS,
  "Text Book": Category.TEXT_BOOK
});

enum Id { P3_O5_K_XL, THE_0_E_XZ_K4_N, THE_6_D_E_KW_EE }

final idValues = EnumValues({
  "p3o5kXL": Id.P3_O5_K_XL,
  "0eXzK4n": Id.THE_0_E_XZ_K4_N,
  "6dEKwEe": Id.THE_6_D_E_KW_EE
});

enum Name { GRAMMER_AND_COMPOSITION, QUANTUM_PHYSICS, ST_ANTHONYS_EM_SCCHOOL }

final nameValues = EnumValues({
  "Grammer and Composition": Name.GRAMMER_AND_COMPOSITION,
  "Quantum Physics": Name.QUANTUM_PHYSICS,
  "St Anthonys EM Scchool": Name.ST_ANTHONYS_EM_SCCHOOL
});

enum Publisher { GYAN_PUBLICATION, G_K_PUBLICATION, J_K_PUBLICATION }

final publisherValues = EnumValues({
  "Gyan Publication": Publisher.GYAN_PUBLICATION,
  "G.K. Publication": Publisher.G_K_PUBLICATION,
  "J.K. Publication": Publisher.J_K_PUBLICATION
});

enum Status { OVERDUE, RETURNED }

final statusValues =
    EnumValues({"overdue": Status.OVERDUE, "returned": Status.RETURNED});

enum Writer { LINNESH_CHAKKO, L_SINGH_MANJIT_KAUR, WREN_AND_MARTIN }

final writerValues = EnumValues({
  "Linnesh Chakko": Writer.LINNESH_CHAKKO,
  "L. SINGH & MANJIT KAUR": Writer.L_SINGH_MANJIT_KAUR,
  "Wren and Martin": Writer.WREN_AND_MARTIN
});

class EnumValues<T> {
  Map<String, T> map;
  late Map<T, String> reverseMap;

  EnumValues(this.map);

  Map<T, String> get reverse {
    reverseMap = map.map((k, v) => MapEntry(v, k));
    return reverseMap;
  }
}
