import 'dart:math';
import 'dart:ui';

class ColorConstant {
  static Color btnColor = const Color(0xffF6B324);
  static Color textbg = const Color(0xffEBEFF8);
  static Color cardbg = const Color(0xffD5F1F7);
}

final List<Color> _alreadyUsedColors = [
  const Color(0xffD4E5EC),
  const Color(0xffF7E0D4),
  const Color(0xffD7F4F9),
  const Color(0xffF9E2D6),
];
Color getRandomColor() {
  Random random = Random();
  int randomIndex = random.nextInt(_alreadyUsedColors.length);
  return _alreadyUsedColors[randomIndex];
}

bool refresh = false;
var loading = false;

bool imageLoad = false;
