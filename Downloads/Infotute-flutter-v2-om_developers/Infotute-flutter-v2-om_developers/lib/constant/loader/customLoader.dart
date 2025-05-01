import 'package:flutter/material.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../service_constant.dart';

class ImageLoader extends StatefulWidget {
  final Color? loaderColor;

  const ImageLoader({Key? key, this.loaderColor = const Color(0xff0B7BBF)})
      : super(key: key);

  @override
  State<ImageLoader> createState() => ImageLoaderState();
}

class ImageLoaderState extends State<ImageLoader>
    with TickerProviderStateMixin {
  AnimationController? rotationController;
  Animation<double>? rotationAnimation;

  @override
  void initState() {
    rotationController ??= AnimationController(
      duration: const Duration(seconds: 2),
      vsync: this,
    );

    rotationAnimation ??= CurvedAnimation(
      parent: rotationController!,
      curve: Curves.linear,
    );

    rotationController!.repeat();
    super.initState();
  }

  @override
  void dispose() {
    rotationController?.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return RotationTransition(
      turns: rotationAnimation!,
      child: Image.asset(
        ImageConstant.student,
        // color: widget.loaderColor,
        height: 45,
        width: 45,
      ),
    );
  }
}

class CustomLoader extends StatefulWidget {
  const CustomLoader({super.key});

  @override
  State<CustomLoader> createState() => _CustomLoaderState();
}

class _CustomLoaderState extends State<CustomLoader> {
  String? getLogo;
  @override
  void initState() {
    getLogoLoader();
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Stack(
        alignment: Alignment.center,
        children: [
          // App logo or image
          getLogo != null
              ? Image.network(
            getLogo!,
            // Replace with your app logo image path
            width: 25,
            height: 25,
          )/*Image.file(
                  File(getLogo!),
                  // Replace with your app logo image path
                  width: 25,
                  height: 25,
                )*/
              : Image.asset(
                  ImageConstant
                      .appLogo, // Replace with your app logo image path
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
    );
  }

  void getLogoLoader() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    setState(() {
      getLogo = sharedPreferences.getString(ServiceConstant.getLogo);
    });
  }
}

/*
class CustomLoader extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return Center(
      child: Stack(
        alignment: Alignment.center,
        children: [
          // App logo or image
          organizationSettingResponse != null ? :Image.asset(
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
    );
  }
}*/
