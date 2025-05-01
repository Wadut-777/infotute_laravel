import 'dart:io';
import 'package:flutter/material.dart';
import 'package:flutter_debouncer/flutter_debouncer.dart';
import 'package:flutter_html/flutter_html.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:html/parser.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/Ui/widgets/search_widget.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/provider/notifictionProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

class NotificationScreen extends StatefulWidget {
  NotificationScreen({required this.isShow});
  bool isShow;

  @override
  State<NotificationScreen> createState() => _NotificationScreenState();
}

class _NotificationScreenState extends State<NotificationScreen> {
  late FToast fToast;
  bool isSearchSubmitted = false;
  final ScrollController _scrollController = ScrollController();
  int currentPage = 1;
  int totalPages = 1;
  bool isLoadingMore = false;
  TextEditingController searchController = TextEditingController();
  bool isLoading = false;
  final Debouncer _debouncer = Debouncer();

  @override
  void initState() {
    print("init..");
    fToast = FToast();
    fToast.init(context);
    _scrollController.addListener(_scrollListener);
    _loadInboxData();
    super.initState();
  }

  @override
  void dispose() {
    isSearchSubmitted = false;
    _scrollController.dispose();
    super.dispose();
  }

  void _scrollListener() {
    if (_scrollController.position.pixels ==
        _scrollController.position.maxScrollExtent) {
      _loadMoreData();
    }
  }

  void _loadInboxData() {
    print("_loadInboxData");
    setState(() {
      isLoading = true;
      print("isLoading>>${isLoading}");
    });
    if (isSearchSubmitted) {
      context
          .read<NotificationProvider>()
          .getSearchNotification(
              searchController.text.trim().toString(), fToast, context)
          .then((value) {
        setState(() {
          isLoading = false;
          print("isLoading<<${isLoading}");
        });
      });
    } else {
      context
          .read<NotificationProvider>()
          .getNotification(fToast, currentPage, context)
          .then((value) {
        setState(() {
          isLoading = false;
          print("isLoading<<${isLoading}");
          currentPage++;
          totalPages = (value!.inbox!.length / 5).ceil();
        });
      });
    }
  }

  void _loadMoreData() {
    print("_loadMoreData");
    if (!isLoadingMore) {
      isLoadingMore = true;
      isSearchSubmitted
          ? context.read<NotificationProvider>().getSearchNotification(
              searchController.text.trim().toString(), fToast, context)
          : context
              .read<NotificationProvider>()
              .getNotification(fToast, currentPage, context)
              .then((_) {
              setState(() {
                currentPage++;
                isLoadingMore = false;
              });
            });
    }
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<NotificationProvider>();
    final inbox = provider.notificationResponse?.inbox ?? [];

    return Scaffold(
      backgroundColor: Colors.white,
      body: Column(
        children: [
          Container(
            alignment: Alignment.center,
            height: 150,
            width: double.infinity,
            decoration: BoxDecoration(
              color: Theme.of(context).primaryColor,
              image: DecorationImage(
                fit: BoxFit.cover,
                image: AssetImage(
                  ImageConstant.studentBg,
                ),
              ),
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                SizedBox(
                  height:statusBarHeight,
                ),
                Row(
                  children: [
                    widget.isShow
                        ? IconButton(
                            onPressed: () {
                              Navigator.of(context).pop(true);
                            },
                            style:
                                TextButton.styleFrom(padding: EdgeInsets.zero),
                            icon: Platform.isIOS
                                ? const Icon(
                                    Icons.arrow_back_ios_new,
                                    color: Colors.white,
                                    size: 25,
                                  )
                                : const Icon(
                                    Icons.arrow_back,
                                    color: Colors.white,
                                    size: 25,
                                  ),
                          )
                        : Container(),
                    Expanded(
                      flex: 2,
                      child: Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 15),
                        child: SearchWidget.searchWidget(context, "Search Notifications",searchController, searchController.text, () {
                          setState(() {
                            isSearchSubmitted = false;
                            searchController.clear();
                            _loadInboxData();
                          });
                        }, (p0) {
                          _debouncer.debounce(Duration(milliseconds: 500),
                                  () {
                                FocusScope.of(context).unfocus();
                                setState(() {
                                  isSearchSubmitted = true;
                                });
                                _loadInboxData();
                              });
                        }, (p0) { })
                      ),
                    ),
                  ],
                ),
                const SizedBox(
                  height: 15,
                ),
                const Padding(
                  padding: EdgeInsets.only(left: 25),
                  child: Text(
                    "Notifications",
                    style: TextStyle(
                        fontSize: 24,
                        fontWeight: FontWeight.w700,
                        color: Colors.white),
                  ),
                ),
              ],
            ),
          ),
          isLoading == false
              ? isSearchSubmitted
                  ? inbox.isNotEmpty && inbox.length.toString().isNotEmpty
                      ? Expanded(
                          child: ListView.builder(
                              controller: _scrollController,
                              padding: const EdgeInsets.fromLTRB(0, 50, 0, 15),
                              shrinkWrap: true,
                              itemCount: inbox.length + 1,
                              itemBuilder: (context, index) {
                                String msg = provider.notificationResponse!.inbox![index].message.toString();
                                String subject = "";
                                String message = "";
                                if(msg.contains("</h3>")){
                                  var split = msg.split("</h3>");
                                  subject = split[0];
                                  subject = subject.replaceAll("<h3>", "");
                                  message = split[1];
                                  message = message.replaceAll("<br>","");
                                }

                                if (index == inbox.length) {
                                  if (currentPage <=
                                          (provider.notificationResponse?.inbox
                                                  ?.length ??
                                              0) &&
                                      !isLoadingMore) {
                                    return Padding(
                                      padding: const EdgeInsets.all(8.0),
                                      child: Center(child: CustomLoader()),
                                    );
                                  } else {
                                    return const SizedBox.shrink();
                                  }
                                }
                                final notification = inbox[index];
                                return InkWell(
                                  onTap: () {
                                    if(notification
                                        .read_at == "") {
                                      String date = DateFormat(
                                          'yyyy-MM-dd HH:mm:ss').format(DateTime
                                          .now());
                                      context
                                          .read<NotificationProvider>()
                                          .sentReadAt(fToast, inbox[index]
                                          .type!, inbox[index].id!, {
                                        "read_at": date
                                      }, context).then((value) {
                                        if(value!["status"] == "success"){
                                          setState(() {
                                            notification.read_at = "read";
                                          });
                                        }
                                      });
                                    }
                                    _showNotificationDialog(
                                        context, index, provider);
                                  },
                                  child: Card(
                                    color: Colors.white,
                                    elevation: 3,
                                    shadowColor: Colors.black54,
                                    shape: RoundedRectangleBorder(
                                        borderRadius:
                                            BorderRadius.circular(15)),
                                    child: Padding(
                                      padding: const EdgeInsets.only(
                                          top: 15),
                                      child: Row(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        mainAxisAlignment:
                                            MainAxisAlignment.start,
                                        children: [
                                          Container(
                                              width: 8,
                                              height: 70,
                                              color:  notification
                                                  .read_at !=
                                                  null &&
                                                  notification
                                                      .read_at!
                                                      .isNotEmpty ? Colors.transparent : Colors.blueAccent
                                          ),
                                          const SizedBox(width: 20),
                                          Container(
                                            height: 50,
                                            width: 50,
                                            decoration: BoxDecoration(
                                              borderRadius:
                                                  BorderRadius.circular(25),
                                              image: notification.image
                                                          .toString()
                                                          .isNotEmpty &&
                                                      notification.image != null
                                                  ? DecorationImage(
                                                      image: NetworkImage(
                                                          notification.image
                                                              .toString()),
                                                      fit: BoxFit.cover)
                                                  : DecorationImage(
                                                      image: AssetImage(
                                                          ImageConstant
                                                              .student),
                                                      fit: BoxFit.cover),
                                            ),
                                          ),
                                          const SizedBox(
                                            width: 5,
                                          ),
                                          Flexible(
                                            flex: 5,
                                            child: Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              children: [
                                                Text(
                                                  notification.user_name!
                                                              .isNotEmpty &&
                                                          notification
                                                                  .user_name !=
                                                              null
                                                      ? notification.user_name
                                                          .toString()
                                                      : "System Admin",
                                                  style: TextStyle(
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      fontSize: 18,
                                                      color: Colors.black),
                                                ),
                                                const SizedBox(
                                                  height: 3,
                                                ),
                                                notification.subject != null &&
                                                        notification.subject
                                                            .toString()
                                                            .isNotEmpty
                                                    ? Text(
                                                        notification.subject
                                                            .toString(),
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            fontSize: 16,
                                                            color: notification
                                                                            .read_at !=
                                                                        null &&
                                                                    notification
                                                                        .read_at!
                                                                        .isNotEmpty
                                                                ? Colors.black38
                                                                : Colors.black),
                                                        maxLines:
                                                            1, // Limit the text to two lines
                                                        overflow: TextOverflow
                                                            .ellipsis, // Add ellipsis if the text overflows
                                                        softWrap: true,
                                                      )
                                                    : Container(),
                                                const SizedBox(
                                                  height: 3,
                                                ),
                                                Html(
                                                  data: message,
                                                  style: {
                                                    "i": Style(fontStyle: FontStyle.italic), // Apply italic style to <i> tag
                                                    "b": Style(fontWeight: FontWeight.bold), // Apply bold style to <b> tag
                                                  },
                                                ),
                                              ],
                                            ),
                                          ),
                                          const Spacer(),
                                          // const Spacer(),
                                          Column(
                                            mainAxisAlignment:
                                                MainAxisAlignment.spaceBetween,
                                            children: [
                                              Text(
                                                FormatedDate.getformatedDate(
                                                    notification.created_at
                                                        .toString()), //inbox[index].created_at.toString(),
                                                style: const TextStyle(
                                                    fontSize: 16,
                                                    fontWeight: FontWeight.w500,
                                                    color:
                                                        /*notification.read_at !=
                                                                    null &&
                                                                notification
                                                                    .read_at!
                                                                    .isNotEmpty
                                                            ? Colors.black38*/
                                                            Colors.black),
                                              ),
                                              const SizedBox(
                                                height: 10,
                                              ),
                                              Image.asset(
                                                ImageConstant.notification_new,
                                                height: 30,
                                              )
                                            ],
                                          ),
                                          const SizedBox(width: 20),
                                        ],
                                      ),
                                    ),
                                  ),
                                );
                              }),
                        )
                      : Expanded(
                          child: SizedBox(
                            height: double.infinity,
                            width: double.infinity,
                            child: Center(
                              child: Column(
                                mainAxisAlignment: MainAxisAlignment.center,
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  Image.asset(
                                    ImageConstant.no_notification,
                                    height: 150,
                                  ),
                                  const Text(
                                    "No Notification Available",
                                    style: TextStyle(
                                        fontSize: 14,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.grey),
                                  ),
                                ],
                              ),
                            ),
                          ),
                        )
                  : inbox.isNotEmpty && inbox.length.toString().isNotEmpty
                      ? Expanded(
                          flex: 12,
                          child: ListView.builder(
                              controller: _scrollController,
                              padding: const EdgeInsets.fromLTRB(0, 0, 0, 0),
                              shrinkWrap: true,
                              itemCount: inbox.length + 1,
                              itemBuilder: (context, index) {

                                if (index == inbox.length) {
                                  if (currentPage < totalPages && !isLoadingMore) {
                                    return Padding(
                                      padding: const EdgeInsets.all(8.0),
                                      child: Center(child: CustomLoader()),
                                    );
                                  } else {
                                    return const SizedBox.shrink();
                                  }
                                }
                                final notification = inbox[index];
                                String msg = notification.message.toString();
                                String subject = "";
                                String message = "";
                                if(msg.contains("</h3>")){
                                  var split = msg.split("</h3>");
                                  subject = split[0];
                                  subject = subject.replaceAll("<h3>", "");
                                  message = split[1];
                                  message = message.replaceAll("<br>","");
                                }
                                return InkWell(
                                  onTap: () {
                                    if(notification.read_at == "") {
                                      String date = DateFormat(
                                          'yyyy-MM-dd HH:mm:ss').format(DateTime
                                          .now());
                                      context
                                          .read<NotificationProvider>()
                                          .sentReadAt(fToast, inbox[index]
                                          .type!, inbox[index].id!, {
                                        "read_at": date
                                      }, context).then((value) {
                                        if(value!["status"] == "success"){
                                          setState(() {
                                            notification.read_at = "read";
                                          });
                                        }
                                      });
                                    }
                                    _showNotificationDialog(
                                        context, index, provider);
                                  },
                                  child: Card(
                                    color: Colors.white,
                                    elevation: 3,
                                    shadowColor: Colors.black54,
                                    shape: RoundedRectangleBorder(
                                        borderRadius:
                                            BorderRadius.circular(15)),
                                    child: Padding(
                                      padding: const EdgeInsets.only(top: 15),
                                      child: Row(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        mainAxisAlignment:
                                            MainAxisAlignment.start,
                                        children: [
                                          Container(
                                              width: 8,
                                              height: 70,
                                              color:  notification
                                                  .read_at !=
                                                  null &&
                                                  notification
                                                      .read_at!
                                                      .isNotEmpty ? Colors.transparent : Colors.blueAccent
                                          ),
                                          const SizedBox(width: 20),
                                          Container(
                                            height: 50,
                                            width: 50,
                                            decoration: BoxDecoration(
                                              borderRadius:
                                                  BorderRadius.circular(25),
                                              image: notification.image
                                                          .toString()
                                                          .isNotEmpty &&
                                                      notification.image != null
                                                  ? DecorationImage(
                                                      image: NetworkImage(
                                                          notification.image
                                                              .toString()),
                                                      fit: BoxFit.cover)
                                                  : DecorationImage(
                                                      image: AssetImage(
                                                          ImageConstant
                                                              .student),
                                                      fit: BoxFit.cover),
                                            ),
                                          ),
                                          const SizedBox(
                                            width: 5,
                                          ),
                                          Flexible(
                                            flex: 5,
                                            child: Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              children: [
                                                Text(
                                                  notification.user_name!
                                                              .isNotEmpty &&
                                                          notification
                                                                  .user_name !=
                                                              null
                                                      ? notification.user_name
                                                          .toString()
                                                      : "System Admin",
                                                  style: const TextStyle(
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      fontSize: 18,
                                                      color: /*notification
                                                                      .read_at !=
                                                                  null &&
                                                              notification
                                                                  .read_at!
                                                                  .isNotEmpty
                                                          ? Colors.black38*/
                                                          Colors.black),
                                                ),
                                                const SizedBox(
                                                  height: 3,
                                                ),
                                                notification.subject != ""
                                                    ? Text(
                                                        notification.subject ?? "",
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            fontSize: 16,
                                                            color: notification
                                                                            .read_at !=
                                                                        null &&
                                                                    notification
                                                                        .read_at!
                                                                        .isNotEmpty
                                                                ? Colors.black38
                                                                : Colors.black),
                                                        maxLines:
                                                            1, // Limit the text to two lines
                                                        overflow: TextOverflow
                                                            .ellipsis, // Add ellipsis if the text overflows
                                                        softWrap: true,
                                                      )
                                                    : Container(),
                                                const SizedBox(
                                                  height: 3,
                                                ),
                                                SizedBox(
                                                  height: 60,
                                                  child: Html(
                                                    data:  message != "" ? message : notification.message.toString(),
                                                    style: {
                                                      "i": Style(fontStyle: FontStyle.italic), // Apply italic style to <i> tag
                                                      "b": Style(fontWeight: FontWeight.bold), // Apply bold style to <b> tag
                                                    },
                                                  ),
                                                ),
                                              ],
                                            ),
                                          ),
                                          const Spacer(),
                                          const Spacer(),
                                          Column(
                                            mainAxisAlignment:
                                                MainAxisAlignment.spaceBetween,
                                            children: [
                                              Text(
                                                FormatedDate.getformatedDate(
                                                    notification.created_at
                                                        .toString()), //inbox[index].created_at.toString(),
                                                style: TextStyle(
                                                    fontSize: 16,
                                                    fontWeight: FontWeight.w500,
                                                    color: Colors.black),
                                              ),
                                              const SizedBox(
                                                height: 10,
                                              ),
                                              Image.asset(
                                                ImageConstant.notification_new,
                                                height: 30,
                                              )
                                            ],
                                          ),
                                          const SizedBox(width: 20),
                                        ],
                                      ),
                                    ),
                                  ),
                                );
                              }),
                        )
                      : Expanded(
                          child: SizedBox(
                            height: double.infinity,
                            width: double.infinity,
                            child: Center(
                              child: Column(
                                mainAxisAlignment: MainAxisAlignment.center,
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  Image.asset(
                                    ImageConstant.no_notification,
                                    height: 150,
                                  ),
                                  const Text(
                                    "No Notification Available",
                                    style: TextStyle(
                                        fontSize: 14,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.grey),
                                  ),
                                ],
                              ),
                            ),
                          ),
                        )
              : const Center(child: CustomLoader()),
        ],
      ),
    );
  }

  Future<void> _showNotificationDialog(
      BuildContext context, int index, NotificationProvider provider) async {
    String msg = provider.notificationResponse!.inbox![index].message.toString();
    String subject = "";
    String message = "";
    if(msg.contains("</h3>")){
      var split = msg.split("</h3>");
      subject = split[0];
      subject = subject.replaceAll("<h3>", "");
      message = split[1];
    }
    await showDialog(
      context: context,
      builder: (BuildContext context) {
        return Dialog(
          backgroundColor: Colors.transparent,
          insetPadding: const EdgeInsets.symmetric(horizontal: 16),
          child: Container(
            height: MediaQuery.of(context).size.height * 1 / 1.7,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(20),
              color: Colors.white,
            ),
            child: Stack(
              fit: StackFit.loose,
              children: [
                Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Container(
                      decoration: BoxDecoration(
                        borderRadius: const BorderRadius.only(
                          topLeft: Radius.circular(20),
                          topRight: Radius.circular(20),
                        ),
                        color: Theme.of(context).primaryColor,
                      ),
                      padding: const EdgeInsets.symmetric(
                          vertical: 20, horizontal: 15),
                      child: Row(
                        children: [
                          Container(
                            height: 50,
                            width: 50,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(25),
                              border: Border.all(color: Colors.white, width: 2),
                              color: Colors.grey,
                              image: provider.notificationResponse!
                                          .inbox![index].image
                                          .toString()
                                          .isNotEmpty &&
                                      provider.notificationResponse!
                                              .inbox![index].image !=
                                          null
                                  ? DecorationImage(
                                      image: NetworkImage(provider
                                          .notificationResponse!
                                          .inbox![index]
                                          .image
                                          .toString()),
                                      fit: BoxFit.cover)
                                  : DecorationImage(
                                      image: AssetImage(ImageConstant.student),
                                      fit: BoxFit.cover),
                            ),
                          ),
                          const SizedBox(width: 8),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  provider.notificationResponse!.inbox![index]
                                      .user_name !=
                                      null &&  provider.notificationResponse!.inbox![index]
                                      .user_name != ""
                                      ? provider.notificationResponse!.inbox![index]
                                      .user_name
                                      .toString()
                                      : "System Admin",
                                  style: const TextStyle(
                                    fontWeight: FontWeight.bold,
                                    fontSize: 18,
                                    color: Colors.white,
                                  ),
                                ),
                                const SizedBox(
                                  height: 5,
                                ),
                                Html(
                                  data:  subject,
                                  style: {
                                    "i": Style(fontStyle: FontStyle.italic), // Apply italic style to <i> tag
                                    "b": Style(fontWeight: FontWeight.bold), // Apply bold style to <b> tag
                                  },
                                ),
                                /*Text(
                                  *//*provider.notificationResponse!.inbox![index]
                                      .subject
                                      .toString(),*//*
                                  subject,
                                  style: const TextStyle(
                                    fontWeight: FontWeight.bold,
                                    fontSize: 18,
                                    color: Colors.white,
                                  ),
                                ),*/
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                    Padding(
                      padding: const EdgeInsets.all(20),
                      child: SingleChildScrollView(
                        child: Html(
                          data:  message == "" ? provider.notificationResponse!.inbox![index].message.toString() : message,
                          style: {
                            "i": Style(fontStyle: FontStyle.italic), // Apply italic style to <i> tag
                            "b": Style(fontWeight: FontWeight.bold), // Apply bold style to <b> tag
                          },
                        ),
                      ),
                    ),
                  ],
                ),
                Positioned(
                  top: 8,
                  right: 15,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.end,
                    children: [
                      InkWell(
                          onTap: (){
                            Navigator.pop(context);
                          },
                          child: const Icon(Icons.close,size: 25,color:Colors.white)),
                      Padding(
                        padding: const EdgeInsets.only(top:15.0),
                        child: Container(
                            alignment: Alignment.topRight,
                            child: Text(
                              FormatedDate.getDetailDate(provider
                                  .notificationResponse!.inbox![index].created_at
                                  .toString()),
                              style: const TextStyle(
                                  fontWeight: FontWeight.w400,
                                  fontSize: 14,
                                  color: Colors.white54),
                            )),
                      ),
                    ],
                  ),
                ),
                provider.notificationResponse!.inbox![index].attachment!
                            .toString()
                            .isNotEmpty &&
                        provider.notificationResponse!.inbox![index] != null
                    ? Positioned(
                        bottom: 5,
                        right: 0,
                        left: 0,
                        child: Padding(
                          padding: const EdgeInsets.symmetric(horizontal: 90),
                          child: ElevatedButton(
                            onPressed: () async {
                              String url = provider.notificationResponse!
                                  .inbox![index].attachment
                                  .toString();
                              // Navigator.pop(context,true);
                              Navigator.push(
                                  context,
                                  CustomRoute(
                                      builder: (context) =>
                                          AttachmentFileScreen(
                                            url: url,
                                            isShow: true,
                                          )));
                            },
                            child: const Text(
                              "ATTACHMENT",
                              style: TextStyle(
                                  fontWeight: FontWeight.w400,
                                  fontSize: 16,
                                  color: Colors.white),
                            ),
                          ),
                        ),
                      )
                    : Container(),
              ],
            ),
          ),
        );
      },
    );
  }
}
