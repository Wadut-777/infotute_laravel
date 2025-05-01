class Assessment {
  String? uniqueId;
  String? name;
  String? photo;
  String? lowest;
  String? highest;
  String? average;
  String? rank;
  String? result;
  String? status;
  String? downloadable;
  List<Subjects>? subjects;
  List<AssessmentsList>? assessments;

  Assessment(
      {this.uniqueId,
        this.name,
        this.photo,
        this.lowest,
        this.highest,
        this.average,
        this.rank,
        this.result,
        this.status,
        this.downloadable,
        this.subjects,
        this.assessments});

  Assessment.fromJson(Map<String, dynamic> json) {
    uniqueId = json['unique_id'];
    name = json['name'];
    photo = json['photo'];
    lowest = json['lowest'];
    highest = json['highest'];
    average = json['average'];
    rank = json['rank'];
    result = json['result'];
    status = json['status'];
    downloadable = json['downloadable'];
    if (json['subjects'] != null) {
      subjects = <Subjects>[];
      json['subjects'].forEach((v) {
        subjects!.add(new Subjects.fromJson(v));
      });
    }
    if (json['assessments'] != null) {
      assessments = <AssessmentsList>[];
      json['assessments'].forEach((v) {
        assessments!.add(new AssessmentsList.fromJson(v));
      });
    }
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = new Map<String, dynamic>();
    data['unique_id'] = this.uniqueId;
    data['name'] = this.name;
    data['photo'] = this.photo;
    data['lowest'] = this.lowest;
    data['highest'] = this.highest;
    data['average'] = this.average;
    data['rank'] = this.rank;
    data['result'] = this.result;
    data['status'] = this.status;
    data['downloadable'] = this.downloadable;
    if (this.subjects != null) {
      data['subjects'] = this.subjects!.map((v) => v.toJson()).toList();
    }
    if (this.assessments != null) {
      data['assessments'] = this.assessments!.map((v) => v.toJson()).toList();
    }
    return data;
  }
}

class Subjects {
  String? subjectId;
  String? subjectName;
  String? subjectCode;
  List<Assessments>? assessments;

  Subjects(
      {this.subjectId, this.subjectName, this.subjectCode, this.assessments});

  Subjects.fromJson(Map<String, dynamic> json) {
    subjectId = json['subject_id'];
    subjectName = json['subject_name'];
    subjectCode = json['subject_code'];
    if (json['assessments'] != null) {
      assessments = <Assessments>[];
      json['assessments'].forEach((v) {
        assessments!.add(new Assessments.fromJson(v));
      });
    }
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = new Map<String, dynamic>();
    data['subject_id'] = this.subjectId;
    data['subject_name'] = this.subjectName;
    data['subject_code'] = this.subjectCode;
    if (this.assessments != null) {
      data['assessments'] = this.assessments!.map((v) => v.toJson()).toList();
    }
    return data;
  }
}

class Assessments {
  String? id;
  String? assessmentId;
  String? name;
  String? type;
  String? totalMark;
  String? passMark;
  String? mark;
  String? abs;
  String? percentage;
  String? gradePoint;
  String? gradeLetter;
  String? result;
  String? highestGrade;
  String? avgGrade;
  String? lowestGrade;
  String? position;

  Assessments(
      {this.id,
        this.assessmentId,
        this.name,
        this.type,
        this.totalMark,
        this.passMark,
        this.mark,
        this.abs,
        this.percentage,
        this.gradePoint,
        this.gradeLetter,
        this.result,
        this.highestGrade,
        this.avgGrade,
        this.lowestGrade,
        this.position});

  Assessments.fromJson(Map<String, dynamic> json) {
    id = json['id'];
    assessmentId = json['assessment_id'];
    name = json['name'];
    type = json['type'];
    totalMark = json['total_mark'];
    passMark = json['pass_mark'];
    mark = json['mark'];
    abs = json['abs'];
    percentage = json['percentage'];
    gradePoint = json['grade_point'];
    gradeLetter = json['grade_letter'];
    result = json['result'];
    highestGrade = json['highest_grade'];
    avgGrade = json['avg_grade'];
    lowestGrade = json['lowest_grade'];
    position = json['position'];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = new Map<String, dynamic>();
    data['id'] = this.id;
    data['assessment_id'] = this.assessmentId;
    data['name'] = this.name;
    data['type'] = this.type;
    data['total_mark'] = this.totalMark;
    data['pass_mark'] = this.passMark;
    data['mark'] = this.mark;
    data['abs'] = this.abs;
    data['percentage'] = this.percentage;
    data['grade_point'] = this.gradePoint;
    data['grade_letter'] = this.gradeLetter;
    data['result'] = this.result;
    data['highest_grade'] = this.highestGrade;
    data['avg_grade'] = this.avgGrade;
    data['lowest_grade'] = this.lowestGrade;
    data['position'] = this.position;
    return data;
  }
}

class AssessmentsList {
  String? id;
  String? name;
  String? type;
  String? totalMark;
  String? passMark;
  String? lowest;
  String? highest;
  String? average;
  String? rank;

  AssessmentsList(
      {this.id,
        this.name,
        this.type,
        this.totalMark,
        this.passMark,
        this.lowest,
        this.highest,
        this.average,
        this.rank});

  AssessmentsList.fromJson(Map<String, dynamic> json) {
    id = json['id'];
    name = json['name'];
    type = json['type'];
    totalMark = json['total_mark'];
    passMark = json['pass_mark'];
    lowest = json['lowest'];
    highest = json['highest'];
    average = json['average'];
    rank = json['rank'];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = new Map<String, dynamic>();
    data['id'] = this.id;
    data['name'] = this.name;
    data['type'] = this.type;
    data['total_mark'] = this.totalMark;
    data['pass_mark'] = this.passMark;
    data['lowest'] = this.lowest;
    data['highest'] = this.highest;
    data['average'] = this.average;
    data['rank'] = this.rank;
    return data;
  }
}