

class RegxConstants {
  static const String OnlyCharacters = r'^[a-zA-Z]*$';
  static const String AustralianMobile = r'(\+61|#|0)4[0-9]{8}';
  static const String RegexForUpperLowerLetters = r"^(?=.*[a-z])(?=.*[A-Z]).{8,}$";
  static const String RegexForNumber = r"^(?=.*?[0-9]).{8,}$";
  static const String RegexForSpecialCharacter = r"^(?=.*?[#?!@$%^&*-]).{8,}$";
  static const String RegexForEmail = r"^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,253}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,253}[a-zA-Z0-9])?)*$";
  static const String RegexForExpiry = r"^(0[1-9]|1[0-2])\/?([0-9]{2}|[0-9]{2})$";
}
