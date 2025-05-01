//------------------------------------------------------------------------------
//============ connectivity_plus for checking internet connectivity ============

import 'package:connectivity_plus/connectivity_plus.dart';
import 'package:http/http.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../service_constant.dart';

bool isNetworkAvail = true;

Future<int> isNetworkAvailable(bool isSpeedCheck) async {
  var connectivityResult = await (Connectivity().checkConnectivity());
  if (connectivityResult.contains(ConnectivityResult.mobile)) {
    // is speed check required
    /*if(isSpeedCheck) {
      if (await isNetworkSpeedGreaterThan50Kbps()) {
        return 0; // proceed api call
      } else {
        return 1; // slow internet
      }
    }else{
      return 0; // proceed api call
    }*/
    return 0;
  } else if (connectivityResult.contains(ConnectivityResult.wifi)) {
    /*if(isSpeedCheck) {
      if (await isNetworkSpeedGreaterThan50Kbps()) {
        return 0; // proceed api call
      } else {
        return 1; // slow internet
      }
    }else{
      return 0; // proceed api call
    }*/
    return 0;
  }
  return 2; // no internet
}

/*Future<bool> isNetworkSpeedGreaterThan50Kbps() async {
  const url = 'http://testing.infotute.com/';
  final stopwatch = Stopwatch()..start();
  try {
    final response = await get(Uri.parse(url!));
    if (response.statusCode == 200) {
      final elapsed = stopwatch.elapsedMilliseconds;
      final speed = response.body.length * 8 / (elapsed / 1000); // Convert bytes to bits
      final speedInKbps = speed / 1024; // Convert bits per second to kilobits per second
      return speedInKbps > 20; // Check if speed is greater than 30 kbps
    }
  } catch (e) {
    print('Error: $e');
  }
  return false; // Return false if unable to measure speed or speed is less than 6 kbps
}*/
