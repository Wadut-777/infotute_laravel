// ignore_for_file: prefer_const_constructors

import 'dart:async';
import 'dart:convert';
import 'dart:io';
import 'dart:math';
import 'package:camera/camera.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:geolocator/geolocator.dart';
import 'package:infotute_app/Ui/drawer/widget/verificationPhotoScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/main.dart';
import 'package:infotute_app/models/OrganizationSettingResponse.dart';
import 'package:infotute_app/models/Teacher/checkIn/attendanceInOut/AttendanceInOutResponse.dart';
import 'package:infotute_app/provider/teacher/CheckIn/teacherCheckInProvider.dart';
import 'package:intl/intl.dart';
// import 'package:location/location.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../../constant/route/customRoute.dart';
import '../../../constant/service_constant.dart';

class CheckInScreen extends StatefulWidget {
  const CheckInScreen({Key? key}) : super(key: key);

  @override
  State<CheckInScreen> createState() => _CheckInScreenState();
}

class _CheckInScreenState extends State<CheckInScreen> {
  late FToast fToast;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  bool _serviceEnabled = false;
  bool _serviceEnabled2 = false;
  late CameraController _cameraController;
  late Future<void> _initializeControllerFuture;
  AttendanceInOutResponse? attendanceInOutResponse;
  OrganizationSettingResponse? organizationSettingResponse;
  bool isInside = false;
  String inTime = "", outTime = "", address = "", attendance = "", inside = "";
  bool isCheckIn = true;
  bool isUploaddllfd = false;
  bool isVerifyImg = false;

  @override
  void initState() {
    print("Current Date>>${finalDate}");
    fToast = FToast();
    fToast.init(context);
    getCurrentPosition();
    super.initState();
  }

  Future<void> initializeCamera() async {
    print("camera>>>${cameras}");
    _cameraController = CameraController(cameras[1], ResolutionPreset.high);
    _initializeControllerFuture = _cameraController.initialize();
  }

  @override
  void dispose() {
    _cameraController.dispose();
    super.dispose();
  }

  String? latitudeData;
  String? longitudeData;

  Future<void> getCurrentPosition() async {
    final hasPermission = await handleLocationPermission();
    if (!hasPermission) return;
    Geolocator.getCurrentPosition(
        desiredAccuracy: LocationAccuracy.high)
        .then((Position position) async {
      setState((){
        latitudeData = position.latitude.toString();
        longitudeData = position.longitude.toString();
      });
      if (_serviceEnabled) {
        SharedPreferences sharedPreferences =
        await SharedPreferences.getInstance();
        setState(() async {
          organizationSettingResponse = OrganizationSettingResponse.fromJson(
              jsonDecode(sharedPreferences
                  .getString(ServiceConstant.organizationSettings)!));
          await initializeCamera();
          await checkAttendanceLocation();
        });
      }
    });

  }

  Future<bool> handleLocationPermission() async {
    LocationPermission permission;

    _serviceEnabled = await Geolocator.isLocationServiceEnabled();
    if (!_serviceEnabled) {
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
    setState(() {});
    return true;
  }

  /*Future getLocation() async {
    try {
      Location location = new Location();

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
      if (_permissionGranted == PermissionStatus.denied) {
        _permissionGranted = await location.requestPermission();
        if (_permissionGranted != PermissionStatus.granted) {
          print("object");
          return Container(
            height: double.infinity,
            width: double.infinity,
            color: Colors.white,
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              crossAxisAlignment: CrossAxisAlignment.center,
              children: [
                Image.asset(
                  ImageConstant.no_content,
                  fit: BoxFit.cover,
                  height: 150,
                ),
                SizedBox(height: 10),
                Text(
                  isInside
                      ? "You are inside of the school perimeter"
                      : "You are outside of the school perimeter",
                  style: TextStyle(
                      fontWeight: FontWeight.w500,
                      fontSize: 18,
                      color: Colors.grey),
                )
              ],
            ),
          );
        }
      }

      _locationData = await location.getLocation();
      setState(() {
        latitudeData = _locationData.latitude.toString();
        longitudeData = _locationData.longitude.toString();
      });

      if (_serviceEnabled) {
        SharedPreferences sharedPreferences =
            await SharedPreferences.getInstance();
        setState(() async {
          organizationSettingResponse = OrganizationSettingResponse.fromJson(
              jsonDecode(sharedPreferences
                  .getString(ServiceConstant.organizationSettings)!));
          await initializeCamera();
          await checkAttendanceLocation();
        });
      }

      // print('thsi si long data $longitude_data');
      // print('thsi si long data $latitude_data');
    } catch (e) {
      print(e);
    }
  }*/

  Future<void> checkAttendanceLocation() async {
    await getAttendanceInOut();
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
      Future.delayed(Duration(seconds: 1), () {
        setState(() {
          _serviceEnabled2 = true;
        });
      });
      print("Is Inside Organization Range: $isInside");
      // You can now proceed with sending the inside/outside status to the attendance API.
    } else {
      print("Organization location data not available.");
    }
  }

// Function to calculate distance between two coordinates (latitude and longitude) using Haversine formula.
  double calculateDistance(double lat1, double lon1, double lat2, double lon2) {
    /* const int earthRadius = 6371; // Radius of the earth in km
    double dLat = _toRadians(lat2 - lat1);
    double dLon = _toRadians(lon2 - lon1);
    double a = pow(sin(dLat / 2), 2) +
        cos(_toRadians(lat1)) * cos(_toRadians(lat2)) * pow(sin(dLon / 2), 2);
    double c = 2 * atan2(sqrt(a), sqrt(1 - a));
    double distance = earthRadius * c;
    return distance * 1000; // Convert to meters*/

    var p = 0.017453292519943295;
    var c = cos;
    var a = 0.5 -
        c((lat2 - lat1) * p) / 2 +
        c(lat1 * p) * c(lat2 * p) * (1 - c((lon2 - lon1) * p)) / 2;
    return 12742 * asin(sqrt(a)) * 1000;
  }

  double _toRadians(double degree) {
    return degree * (pi / 180);
  }

  Future<void> getAttendanceInOut() async {
    attendanceInOutResponse = await context
        .read<TeacherCheckInProvider>()
        .getAttendanceInOut(finalDate, context, fToast);
    if (attendanceInOutResponse != null) {
      setState(() {});
      if (attendanceInOutResponse!.referenceImage == "") {
        ToastUtils.showToast("Please verify your photo first.", fToast);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => VerificationPhotoScreen()));
      }
      isUploaddllfd = true;
      inTime = attendanceInOutResponse!.inTime!.toString();
      outTime = attendanceInOutResponse!.outTime!.toString();
      if (attendanceInOutResponse!.inTime!.isEmpty &&
          attendanceInOutResponse!.outTime!.isEmpty) {
        isCheckIn = true;
      } else if (attendanceInOutResponse!.inTime!.isNotEmpty &&
          attendanceInOutResponse!.outTime!.isEmpty) {
        isCheckIn = false;
      } else if (attendanceInOutResponse!.inTime!.isNotEmpty &&
          attendanceInOutResponse!.outTime!.isNotEmpty) {
        isCheckIn = true;
      }
      setState(() {});
    }
  }

  void _takePictureAndSendData() async {
    try {
      // Ensure that the camera is initialized before taking the picture
      await _initializeControllerFuture;

      // Take a picture using the front camera
      final XFile image = await _cameraController.takePicture();

      print("Image File>>${image.name}");
      String status = isInside ? "inside" : "outside";
      if (inTime.isNotEmpty) {
        status = "checkout";
      }
      Map? result;
      if (image != null && image.toString().isNotEmpty) {
        result = await context
            .read<TeacherCheckInProvider>()
            .selfAttendance(status, image, fToast, context);
        setState(() {});
      }

      if (result != null) {
        if (!result['isError']) {
          await getAttendanceInOut();
          if (attendanceInOutResponse != null) {
            if (attendanceInOutResponse!.referenceImage!.isNotEmpty) {
              isVerifyImg = true;
            }
            if (attendanceInOutResponse!.instAddress!.isNotEmpty) {
              address = attendanceInOutResponse!.instAddress!;
            }
            attendance = "Face Identification Successfull";
            inside = "You are $status the campus";
            setState(() {});
          }
        }
      } else {
        Fluttertoast.showToast(msg: "Response Body is empty");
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

    return WillPopScope(
        onWillPop: () async {
          Navigator.pop(context, true);
          return true;
        },
        child: !_serviceEnabled2
            ? Scaffold(
                backgroundColor: Colors.white,
                appBar: AppBar(
                  backgroundColor: Colors.white,
                  iconTheme:
                      IconThemeData(color: Theme.of(context).primaryColor),
                  elevation: 0,
                ),
                body: Center(
                  child: isInside
                      ? Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          crossAxisAlignment: CrossAxisAlignment.center,
                          children: [
                            Image.asset(
                              ImageConstant.approvedIcon,
                              fit: BoxFit.cover,
                              height: 150,
                            ),
                            SizedBox(
                              height: 10,
                            ),
                            Text(
                              "You are inside of the school perimeter",
                              style: TextStyle(
                                  fontWeight: FontWeight.w500,
                                  fontSize: 18,
                                  color: Colors.grey),
                            )
                          ],
                        )
                      : Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          crossAxisAlignment: CrossAxisAlignment.center,
                          children: [
                            Image.asset(
                              ImageConstant.no_content,
                              fit: BoxFit.cover,
                              height: 150,
                            ),
                            SizedBox(
                              height: 10,
                            ),
                            Text(
                              "You are outside of the school perimeter",
                              style: TextStyle(
                                  fontWeight: FontWeight.w500,
                                  fontSize: 18,
                                  color: Colors.grey),
                            )
                          ],
                        ),
                ),
              )
            : Scaffold(
                body: Stack(
                  children: [
                    Positioned.fill(
                      child: FutureBuilder<void>(
                        future: _initializeControllerFuture,
                        builder: (context, snapshot) {
                          if (snapshot.connectionState ==
                              ConnectionState.done) {
                            return CameraPreview(_cameraController);
                          } else {
                            return Center(child: CircularProgressIndicator());
                          }
                        },
                      ),
                    ),
                    Positioned(
                        top: statusBarHeight + 20,
                        left: 20,
                        child: InkWell(
                          onTap: () {
                            Navigator.of(context).pop(true);
                          },
                          child: Container(
                            padding: EdgeInsets.all(10),
                            decoration: BoxDecoration(
                                color: Colors.black54, shape: BoxShape.circle),
                            child: Center(
                                child: Icon(
                              Platform.isAndroid
                                  ? Icons.arrow_back
                                  : Icons.arrow_back_ios,
                              color: Colors.white,
                            )),
                          ),
                        )),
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
                                    borderRadius: BorderRadius.circular(25),
                                  ),
                                  elevation: 3,
                                  backgroundColor: Color(0xffA4D3E2),
                                ),
                                child: Text(
                                  isCheckIn ? "CHECK IN" : "CHECK OUT",
                                  style: TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w500,
                                      color: Colors.white),
                                ),
                              ),
                              SizedBox(
                                height: 20,
                              ),
                              Row(
                                mainAxisAlignment:
                                    MainAxisAlignment.spaceBetween,
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  if (isUploaddllfd)
                                    Flexible(
                                      child: Column(
                                        children: [
                                          if (inTime.isNotEmpty)
                                            Row(
                                              children: [
                                                Image.asset(
                                                  ImageConstant.checkIn,
                                                  height: 25,
                                                  fit: BoxFit.cover,
                                                  color:
                                                      const Color(0xff006400),
                                                ),
                                                Text(
                                                  "In: $inTime",
                                                  style: TextStyle(
                                                      color: Color(0xff006400),
                                                      fontSize: 12),
                                                ),
                                              ],
                                            ),
                                          if (outTime.isNotEmpty)
                                            Row(
                                              children: [
                                                Image.asset(
                                                  ImageConstant.checkOut,
                                                  height: 25,
                                                  fit: BoxFit.cover,
                                                  color: Colors.red,
                                                ),
                                                Text("Out: $outTime",
                                                    style: TextStyle(
                                                        color: Colors.red,
                                                        fontSize: 12)),
                                              ],
                                            ),
                                          if (attendance.isNotEmpty)
                                            Text(
                                              attendance,
                                              style: TextStyle(
                                                  color: Color(0xff81C784)),
                                            ),
                                          if (inside.isNotEmpty)
                                            Text(
                                              inside,
                                              style: TextStyle(
                                                  color: Color(0xff81C784)),
                                            ),
                                          if (address.isNotEmpty) Text(address),
                                        ],
                                      ),
                                    ),
                                  if (isVerifyImg &&
                                      attendanceInOutResponse != null)
                                    Column(
                                      children: [
                                        Card(
                                            color: Colors.white,
                                            elevation: 2,
                                            child: Padding(
                                              padding:
                                                  const EdgeInsets.all(8.0),
                                              child: Image.network(
                                                attendanceInOutResponse!
                                                    .referenceImage
                                                    .toString(),
                                                fit: BoxFit.cover,
                                                height: 100,
                                              ),
                                            )),
                                        Text("Ref Image ")
                                      ],
                                    ),
                                  if (attendanceInOutResponse != null)
                                    Card(
                                        color: Colors.white,
                                        elevation: 2,
                                        child: Padding(
                                          padding: const EdgeInsets.all(8.0),
                                          child: Image.network(
                                            attendanceInOutResponse!
                                                .referenceImage
                                                .toString(),
                                            width: 100,
                                            fit: BoxFit.cover,
                                            height: 150,
                                          ),
                                        ))
                                ],
                              ),
                            ],
                          ),
                        ),
                      ),
                    ),
                  ],
                ),
              ));
  }
}
