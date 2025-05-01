// ignore_for_file: prefer_const_constructors, use_build_context_synchronously

import 'dart:async';
import 'dart:convert';
import 'dart:io';
import 'dart:math';

import 'package:camera/camera.dart';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:geolocator/geolocator.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/main.dart';
import 'package:infotute_app/models/OrganizationSettingResponse.dart';
import 'package:infotute_app/models/Teacher/checkIn/attendanceInOut/AttendanceInOutResponse.dart';
import 'package:infotute_app/provider/organizationSettingProvider.dart';
import 'package:infotute_app/provider/teacher/CheckIn/teacherCheckInProvider.dart';
import 'package:intl/intl.dart';
// import 'package:location/location.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../constant/service_constant.dart';
import '../../../provider/teacher/Approval/teacherApprovalProvider.dart';

class VerificationPhotoScreen extends StatefulWidget {
  const VerificationPhotoScreen({Key? key}) : super(key: key);

  @override
  State<VerificationPhotoScreen> createState() =>
      _VerificationPhotoScreenState();
}

class _VerificationPhotoScreenState extends State<VerificationPhotoScreen> {
  late FToast fToast;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  bool _serviceEnabled = false;
  late CameraController _cameraController;
  late Future<void> _initializeControllerFuture;
  // AttendanceInOutResponse? attendanceInOutResponse;
  OrganizationSettingResponse? organizationSettingResponse;
  File? file;
  String? fileName;
  String filePath = '';
  bool isInside = false;
  // Location location = Location();
  @override
  void initState() {
    print("Current Date>>${finalDate}");
    fToast = FToast();
    fToast.init(context);
    getCurrentPosition();

    print("camera>>>${cameras}");
    _cameraController = CameraController(cameras[1], ResolutionPreset.high);
    _initializeControllerFuture = _cameraController.initialize();
    fetIdentityImageData();
    super.initState();
  }

  @override
  void dispose() {
    _cameraController.dispose();
    positionStream?.cancel();
    super.dispose();
  }

  String? latitudeData;
  String? longitudeData;
  StreamSubscription<Position>? positionStream;

  Future<void> getCurrentPosition() async {
    final hasPermission = await handleLocationPermission();
    if (!hasPermission) return;
    LocationSettings locationSettings = const LocationSettings(
      accuracy: LocationAccuracy.high, //accuracy of the location data
      // minimum distance (measured in meters), device must move horizontally before an update event is generated.
    );
    Geolocator.getCurrentPosition(
        desiredAccuracy: LocationAccuracy.high)
        .then((Position position) async {
      setState(() {
        latitudeData = position.longitude.toString();
        longitudeData = position.latitude.toString();
      });
      if (_serviceEnabled) {
        SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
        organizationSettingResponse = OrganizationSettingResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.organizationSettings)!));
        setState(() {

        });
        checkAttendanceLocation();
      }
    });
  }

  Future<bool> handleLocationPermission() async {
    bool serviceEnabled;
    LocationPermission permission;

    serviceEnabled = await Geolocator.isLocationServiceEnabled();
    if (!serviceEnabled) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(
          content: Text('Location services are disabled. Please enable the services')));
      return false;
    }
    permission = await Geolocator.checkPermission();
    if (permission == LocationPermission.denied) {
      permission = await Geolocator.requestPermission();
      if (permission == LocationPermission.denied) {
        ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Location permissions are denied')));
        return false;
      }
    }
    if (permission == LocationPermission.deniedForever) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(
          content: Text('Location permissions are permanently denied, we cannot request permissions.')));
      return false;
    }
    return true;
  }
  /*Future getLocation() async {
    try {

      PermissionStatus _permissionGranted;
      LocationData _locationData;

      _serviceEnabled = await location.serviceEnabled();
      if (!_serviceEnabled) {
        _serviceEnabled = await location.requestService();
        if (!_serviceEnabled) {
          return;
        }
      }

      _permissionGranted = await location.hasPermission();
      // if (_permissionGranted == PermissionStatus.denied) {
      //   _permissionGranted = await location.requestPermission();
      //   if (_permissionGranted != PermissionStatus.granted) {
      //     print("object");
      //     return Container(
      //       height: double.infinity,
      //       width: double.infinity,
      //       color: Colors.white,
      //       child: Column(
      //         mainAxisAlignment: MainAxisAlignment.center,
      //         crossAxisAlignment: CrossAxisAlignment.center,
      //         children: [
      //           Image.asset(
      //             ImageConstant.no_content,
      //             fit: BoxFit.cover,
      //             height: 150,
      //           ),
      //           SizedBox(height: 10),
      //           Text(
      //             "You are outside of the school perimeter",
      //             style: TextStyle(
      //                 fontWeight: FontWeight.w500,
      //                 fontSize: 18,
      //                 color: Colors.grey),
      //           )
      //         ],
      //       ),
      //     );
      //   }
      // }

      _locationData = await location.getLocation();
      setState(() {
        latitudeData = _locationData.longitude.toString();
        longitudeData = _locationData.latitude.toString();
      });

      if (_serviceEnabled) {
        SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
        organizationSettingResponse = OrganizationSettingResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.organizationSettings)!));
        setState(() {

        });
          checkAttendanceLocation();
      }

      // print('thsi si long data $longitude_data');
      // print('thsi si long data $latitude_data');
    } catch (e) {
      print(e);
    }
  }*/

  void checkAttendanceLocation() {
    if (organizationSettingResponse != null &&
        organizationSettingResponse!.inst_latitude != null &&
        organizationSettingResponse!.inst_longitude != null &&
        organizationSettingResponse!.inst_radius != null) {
      double organizationLatitude =
          double.parse(organizationSettingResponse!.inst_latitude!);
      double organizationLongitude =
          double.parse(organizationSettingResponse!.inst_longitude!);
      double organizationRadius =
          double.parse(organizationSettingResponse!.inst_radius!);

      double deviceLatitude = double.parse(latitudeData!);
      double deviceLongitude = double.parse(longitudeData!);

      double distance = calculateDistance(organizationLatitude,
          organizationLongitude, deviceLatitude, deviceLongitude);
      setState(() {
        isInside = distance <= organizationRadius;
      });

      print("Is Inside Organization Range: $isInside");
      // You can now proceed with sending the inside/outside status to the attendance API.
    } else {
      print("Organization location data not available.");
    }
  }

// Function to calculate distance between two coordinates (latitude and longitude) using Haversine formula.
  double calculateDistance(double lat1, double lon1, double lat2, double lon2) {
    const int earthRadius = 6371; // Radius of the earth in km
    double dLat = _toRadians(lat2 - lat1);
    double dLon = _toRadians(lon2 - lon1);
    double a = pow(sin(dLat / 2), 2) +
        cos(_toRadians(lat1)) * cos(_toRadians(lat2)) * pow(sin(dLon / 2), 2);
    double c = 2 * atan2(sqrt(a), sqrt(1 - a));
    double distance = earthRadius * c;
    return distance * 1000; // Convert to meters
  }

  double _toRadians(double degree) {
    return degree * (pi / 180);
  }

  void fetIdentityImageData() async {
    context.read<TeacherApprovalProvider>().getIdentityImage(context, fToast);
  }
/*
  selectFile() async {
    final result = await FilePicker.platform.pickFiles();
    if (result != null) {
      setState(() {
        filePath = result.files.single.path!;
        file = File(filePath);
        fileName = file!.path.split('/').last;

        if (file != null) {
          context
              .read<TeacherApprovalProvider>()
              .postVerificationPhoto(file, fToast, context);
        } else {
          print("elseeee.....");
        }
      });
    }
  }*/

  void _takePictureAndSendData() async {
    try {
      // Ensure that the camera is initialized before taking the picture
      await _initializeControllerFuture;

      // Take a picture using the front camera
      final XFile image = await _cameraController.takePicture();
      File file = File(image.path);
      print("Image File>>${image.name}");
      print("Image path>>${image.path}");

      if (image != null && image.toString().isNotEmpty) {
        context
            .read<TeacherApprovalProvider>()
            .postVerificationPhoto(file, fToast, context);
      }

      // Here, you can send the image file to the API using your preferred HTTP library
      // Replace `yourApiCallMethod` with the actual method you use to send the image.
      // For example, if you use Dio for HTTP requests:
      // FormData formData = FormData.fromMap({
      //   'image': await MultipartFile.fromFile(image.path),
      // });
      // Response response = await Dio().post('your_api_endpoint', data: formData);

      // After sending the image, you can process the API response and handle it accordingly.
    } catch (e) {
      print("Error taking picture: $e");
    }
  }
  /* Widget _camera({required BuildContext context, required Size size}) => Stack(children: <Widget>[
     this._cameraController!.value.isInitialized
         ? Transform.scale(
         scale: this._cameraController!.value.aspectRatio / size.aspectRatio,
         child: GestureDetector(
             child: Center(
                 child: AspectRatio(
                     aspectRatio: this._cameraController!.value.aspectRatio,
                     child: CameraPreview(this._cameraController!))),
             onDoubleTap: () {
               if (this._cameraFaceFront) {
                 this._cameraFaceFront = !this._cameraFaceFront;
                 this._initCamera(camera: widget.cameras.last);
               } else {
                 this._cameraFaceFront = !this._cameraFaceFront;
                 this._initCamera(camera: widget.cameras.first);
               }
             }))
         : Container(),
   ]);*/

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<TeacherApprovalProvider>();

    return !_serviceEnabled
        ? Scaffold(
            backgroundColor: Colors.white,
            appBar: AppBar(
              backgroundColor: Colors.white,
              iconTheme: IconThemeData(color: Theme.of(context).primaryColor),
              elevation: 0,
            ),
            body: Center(
              // child: Column(
              //   mainAxisAlignment: MainAxisAlignment.center,
              //   crossAxisAlignment: CrossAxisAlignment.center,
              //   children: [
              //     Image.asset(
              //       ImageConstant.no_content,
              //       fit: BoxFit.cover,
              //       height: 150,
              //     ),
              //     SizedBox(
              //       height: 10,
              //     ),
              //     Text(
              //       "You are outside of the school perimeter",
              //       style: TextStyle(
              //           fontWeight: FontWeight.w500,
              //           fontSize: 18,
              //           color: Colors.grey),
              //     )
              //   ],
              // ),
              child: CustomLoader(),
            ),
          )
        : Scaffold(
            body: Stack(
              children: [
                Positioned.fill(
                  child: FutureBuilder<void>(
                    future: _initializeControllerFuture,
                    builder: (context, snapshot) {
                      if (snapshot.connectionState == ConnectionState.done) {
                        return CameraPreview(_cameraController);
                      } else {
                        return Center(child: CircularProgressIndicator());
                      }
                    },
                  ),
                ),
                // Positioned(
                //     top: statusBarHeight + 20,
                //     left: 20,
                //     child: InkWell(
                //       onTap: () {
                //         Navigator.of(context).pop(true);
                //       },
                //       child: Container(
                //         padding: EdgeInsets.all(10),
                //         decoration: BoxDecoration(
                //             color: Colors.black54, shape: BoxShape.circle),
                //         child: Center(
                //             child: Icon(
                //           Platform.isAndroid
                //               ? Icons.arrow_back
                //               : Icons.arrow_back_ios,
                //           color: Colors.white,
                //         )),
                //       ),
                //     )),
                Positioned(
                  bottom: 0,
                  left: 0,
                  right: 0,
                  // height: MediaQuery.of(context).size.height / 3,
                  child: Container(
                    color: Colors.white,
                    child: SingleChildScrollView(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.center,
                        children: [
                          SizedBox(
                            height: 10,
                          ),
                          ElevatedButton(
                            onPressed: _takePictureAndSendData,
                            style: ElevatedButton.styleFrom(
                              shape: RoundedRectangleBorder(
                                  // borderRadius: BorderRadius.circular(25),
                                  ),
                              fixedSize: Size(200, 40),
                              elevation: 3,
                              backgroundColor: Colors.blueAccent,
                            ),
                            child: Text(
                              "CHANGE PHOTO",
                              style: TextStyle(
                                  fontSize: 16,
                                  letterSpacing: 2,
                                  fontWeight: FontWeight.bold,
                                  color: Colors.black),
                            ),
                          ),
                          SizedBox(
                            height: 20,
                          ),
                          /*provider.identityImageResponse != null
                              ? */
                          SizedBox(
                            height: 210,
                            child: ListView.builder(
                                itemCount: provider.identityImageResponse!
                                    .faceRecognitionDataDetails!.length,
                                shrinkWrap: true,
                                scrollDirection: Axis.horizontal,
                                itemBuilder: (context, i) {
                                  return Column(
                                    children: [
                                      Card(
                                        color: Colors.white,
                                        elevation: 2,
                                        child: Padding(
                                          padding: const EdgeInsets.all(8.0),
                                          child: Image.network(
                                            provider
                                                .identityImageResponse!
                                                .faceRecognitionDataDetails![i]
                                                .userImage
                                                .toString(),
                                            /*snapshot
                                                      .data!
                                                      .faceRecognitionDataDetails![
                                                          1]
                                                      .userImage
                                                      .toString(),*/
                                            fit: BoxFit.cover,
                                            height: 150,
                                          ),
                                        ),
                                      ),
                                      SizedBox(height: 10),
                                      Padding(
                                        padding:
                                            const EdgeInsets.only(right: 8.0),
                                        child: Align(
                                          alignment: Alignment.topRight,
                                          child: Text(
                                            provider
                                                .identityImageResponse!
                                                .faceRecognitionDataDetails![i]
                                                .status
                                                .toString(),
                                            style: TextStyle(
                                              fontSize: 18,
                                              fontWeight: FontWeight.w500,
                                            ),
                                          ),
                                        ),
                                      ),
                                    ],
                                  );
                                }),
                          ),

                          // : CustomLoader(),
                          SizedBox(height: 30)
                        ],
                      ),
                    ),
                  ),
                ),
              ],
            ),
          );
  }
}
