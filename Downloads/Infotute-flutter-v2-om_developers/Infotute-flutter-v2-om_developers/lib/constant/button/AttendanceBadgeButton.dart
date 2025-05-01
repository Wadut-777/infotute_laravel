import 'package:flutter/material.dart';
import 'package:badges/badges.dart' as badges;


class AttendanceBadgeButton extends StatefulWidget {
  const AttendanceBadgeButton({Key? key,required this.code,required this.text,required this.badgeValue,required this.onPressed,this.selected =false,required this.color}) : super(key: key);
  final String code;
  final String text;
  final String badgeValue;
  final VoidCallback onPressed;
  final bool selected;
  final String color;

  @override
  State<AttendanceBadgeButton> createState() => _AttendanceBadgeButtonState();
}

class _AttendanceBadgeButtonState extends State<AttendanceBadgeButton> {

  @override
  void initState() {
    // isSelected = widget.selected;
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final hasBadge = widget.badgeValue != null && widget.badgeValue != "0";

    return hasBadge ? badges.Badge(
      position: badges.BadgePosition.topEnd(top: 0, end: -4),
      badgeAnimation: const badges.BadgeAnimation.rotation(
        animationDuration: Duration(seconds: 1),
        colorChangeAnimationDuration: Duration(seconds: 1),
        loopAnimation: false,
        curve: Curves.fastOutSlowIn,
        colorChangeAnimationCurve: Curves.easeInCubic,
      ),
      badgeStyle: badges.BadgeStyle(
        shape: badges.BadgeShape.circle,
        badgeColor: const Color(0xff05A3B8),
        padding: const EdgeInsets.all(5),
        borderRadius: BorderRadius.circular(4),
        elevation: 0,
      ),
      badgeContent:  Text(
        widget.badgeValue.toString(),
        style: const TextStyle(color: Colors.white),
      ),
      child: InkWell(
        onTap: (){
          widget.onPressed();
        },
        child: Container(
          width: 80,
          height: 60,
          decoration: ShapeDecoration(
              color: Color(int.parse(widget.color.replaceAll('#', '0xff'))),
              shape:RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(15),
          )),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.center,
            mainAxisAlignment: MainAxisAlignment.spaceEvenly,
            children: [
              Text(
                widget.code,
                style: const TextStyle(
                  fontWeight: FontWeight.w400,
                  fontSize: 14,
                  color: Colors.black,
                ),
              ),
              Text(
                widget.text,
                style: const TextStyle(
                  fontWeight: FontWeight.w400,
                  fontSize: 12,
                  color: Colors.black,
                ),
              ),
            ],
          ),
        ),
      ),
    ) : InkWell(
      onTap: (){
        widget.onPressed();
      },
      child: Container(
        width: 80,
        height: 60,
        decoration: ShapeDecoration(
            color: Color(int.parse(widget.color.replaceAll('#', '0xff'))),
            shape:RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(15),
            )),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.center,
          mainAxisAlignment: MainAxisAlignment.spaceEvenly,
          children: [
            Text(
              widget.code,
              style: const TextStyle(
                fontWeight: FontWeight.w400,
                fontSize: 14,
                color: Colors.black,
              ),
            ),
            Text(
              widget.text,
              style: const TextStyle(
                fontWeight: FontWeight.w400,
                fontSize: 12,
                color: Colors.black,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
