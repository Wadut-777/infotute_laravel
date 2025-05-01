// ignore_for_file: prefer_const_constructors, avoid_print

import 'package:firebase_messaging/firebase_messaging.dart';
import 'package:flutter/material.dart';
import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import 'package:html/parser.dart';

//
FirebaseMessaging messaging = FirebaseMessaging.instance;

class NotificationService {
  static final FlutterLocalNotificationsPlugin
      _flutterLocalNotificationsPlugin = FlutterLocalNotificationsPlugin();

  static void initialize() async {
    print("notification c..");

    iOSPermission();
    AndroidInitializationSettings androidInitializationSettings =
        AndroidInitializationSettings('@mipmap/app_icon');
    DarwinInitializationSettings initializationSettingsIOS =
        DarwinInitializationSettings(
            requestSoundPermission: true,
            requestBadgePermission: true,
            requestAlertPermission: true,
            onDidReceiveLocalNotification: (int id, String? title, String? body,
                String? payload) async {});
    InitializationSettings initializationSettings = InitializationSettings(
      android: androidInitializationSettings,
      iOS: initializationSettingsIOS,
    );

    await _flutterLocalNotificationsPlugin.initialize(initializationSettings,
        onDidReceiveNotificationResponse: (NotificationResponse res) async {});
  }

  static void iOSPermission() async {
    print("ios permissionmethod..");
    await messaging.setForegroundNotificationPresentationOptions(
      alert: true,
      badge: true,
      sound: true,
    );
  }

  static Future<void> showNotification(RemoteMessage message) async {
    final id = DateTime.now().millisecondsSinceEpoch ~/ 1000;
    RemoteNotification? notification = message.notification;
    // AndroidNotification? android = message.notification!.android;
    try {
      // if (notification != null && android != null) {
      print("NOTIFICATION");
      // print(channel.name);
      print(notification!.title);
      NotificationDetails notificationDetails = NotificationDetails(
          android: AndroidNotificationDetails(
            "infotuteNotification",
            "channel",
            priority: Priority.high,
            importance: Importance.max,
            icon: '@mipmap/app_icon',
          ),
          iOS: DarwinNotificationDetails());
      String plainText = parse(notification.body).documentElement!.text;
      await _flutterLocalNotificationsPlugin.show(
        id,
        "Infotute - ${notification.title}",
        plainText,
        notificationDetails,
        // payload: message.data['_id'],
        // NotificationDetails(
        //   android: AndroidNotificationDetails(
        //     channel.id,
        //     // "TopShop",
        //     channel.name,
        //     channelDescription: channel.description,
        //     color: Colors.transparent,
        //     playSound: true,
        //     icon: '@drawable/ic_notification_icon',
        //   ),
        //   // message.data.hashCode,
        //   // message.data['title'],
        //   // message.data['body'],
        //   // NotificationDetails(
        //   //   android: androidDetails,
        // ),
      );
      // }
    } on Exception catch (e) {
      print("EXCEPTION");
      print(e);
    }
  }
}
