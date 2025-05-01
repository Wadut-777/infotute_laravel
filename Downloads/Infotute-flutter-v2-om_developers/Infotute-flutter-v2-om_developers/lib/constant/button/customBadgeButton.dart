import 'package:flutter/material.dart';
import 'package:badges/badges.dart' as badges;


class CustomBadgeButton extends StatefulWidget {
  final String text;
  final String badgeValue;
  final VoidCallback onPressed;
  final bool selected;
  // final Color color;




  const CustomBadgeButton({required this.text, required this.badgeValue,required this.onPressed, this.selected = false,});

  @override
  State<CustomBadgeButton> createState() => _CustomBadgeButtonState();
}

class _CustomBadgeButtonState extends State<CustomBadgeButton> {
  bool isSelected = false;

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
      child: ElevatedButton(
        onPressed: () {
        /*  print("on clicked>>${isSelected}");
          setState(() {
            isSelected = !isSelected;
          });
          print("on clicked>>${isSelected}");*/
          widget.onPressed();
        },
        style: ElevatedButton.styleFrom(
          elevation:  3,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(10),
          ),
          backgroundColor: widget.selected ? Colors.blue : Colors.white
          ,
        ),
        child: Text(
          widget.text,
          style: const TextStyle(
            fontWeight: FontWeight.w400,
            fontSize: 16,
            color: Colors.black,
          ),
        ),
      ),
    ) : ElevatedButton(
      onPressed: () {
        /*setState(() {
          print("on clicked???${isSelected}");
          isSelected = !isSelected;
          print("on clicked???${isSelected}");
        });*/
        widget.onPressed();
      },
      style: ElevatedButton.styleFrom(
        elevation:  3,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(10),
        ),
        backgroundColor:   widget.selected ? Colors.blue : Colors.white,

      ),
      child: Text(
        widget.text,
        style: const TextStyle(
          fontWeight: FontWeight.w400,
          fontSize: 16,
          color: Colors.black,
        ),
      ),
    );
  }
}