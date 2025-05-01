import 'package:flutter/material.dart';
import 'package:infotute_app/constant/button/ButtonDesing.dart';


Widget noInternet(
  BuildContext context,
  setStateNoInternate,
  Animation<dynamic>? buttonSqueezeanimation,
  AnimationController? buttonController,
) {
  return Center(
    child: SingleChildScrollView(
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          noIntImage(),
          noIntText(context),
          noIntDec(context),
          AppBtn(
            title: "TRY_AGAIN_INT_LBL",
            btnAnim: buttonSqueezeanimation,
            btnCntrl: buttonController,
            onBtnSelected: setStateNoInternate,
          )
        ],
      ),
    ),
  );
}

noIntImage() {
  return Image.asset(
    "assets/images/no_internet.png",
    fit: BoxFit.contain,
  );
}

noIntText(BuildContext context) {
  return Text(
    "NO_INTERNET",
    style: Theme.of(context).textTheme.headlineSmall!.copyWith(
          color: Colors.black,
          fontWeight: FontWeight.normal,
        ),
  );
}

noIntDec(BuildContext context) {
  return Container(
    padding: const EdgeInsets.only(top: 30.0, left: 30.0, right: 30.0),
    child: Text(
      "NO_INTERNET_DISC",
      textAlign: TextAlign.center,
      style: Theme.of(context).textTheme.titleLarge!.copyWith(
            color: Colors.black87,
            fontWeight: FontWeight.normal,
          ),
    ),
  );
}
