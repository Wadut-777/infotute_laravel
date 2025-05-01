import 'package:flutter/material.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';

class AppLoader extends StatefulWidget {
  final bool showLoader;
  final Widget child;
  const AppLoader({Key? key, required this.showLoader, required this.child})
      : super(key: key);

  @override
  State<AppLoader> createState() => _AppLoaderState();
}

class _AppLoaderState extends State<AppLoader> {
  @override
  Widget build(BuildContext context) {
    return Stack(
      children: [
        widget.child,
        Visibility(
          visible: widget.showLoader,
          child: loader(),
        )
      ],
    );
  }

  Widget loader() {
    return SizedBox(
      width: double.infinity,
      height: double.infinity,
      child: Center(
        child: Stack(
          alignment: Alignment.center,
          children: [
            // App logo or image
            Image.asset(
              ImageConstant.appLogo, // Replace with your app logo image path
              width: 25,
              height: 25,
            ),
            // Circular loaders around the logo
            SizedBox(
              width: 60,
              height: 60,
              child: CircularProgressIndicator(
                valueColor: AlwaysStoppedAnimation<Color>(
                  Theme.of(context).primaryColor, // Use your primary color
                ),
              ),
            ),
            Positioned.fill(
              child: RotationTransition(
                turns: AlwaysStoppedAnimation(0.5), // Adjust the rotation speed
                child: CircularProgressIndicator(
                  valueColor: AlwaysStoppedAnimation<Color>(
                    Theme.of(context).primaryColor, // Use your primary color
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
      // child: Stack(
      //   children: [
      //     Container(
      //       width: double.infinity,
      //       height: double.infinity,
      //       color: Colors.black.withOpacity(0.5),
      //     ),
      //     Center(
      //       child: CircularProgressIndicator(
      //         color: HexColor("#944fb1"),
      //       ),
      //     ),
      //   ],
      // ),
    );
  }
}
