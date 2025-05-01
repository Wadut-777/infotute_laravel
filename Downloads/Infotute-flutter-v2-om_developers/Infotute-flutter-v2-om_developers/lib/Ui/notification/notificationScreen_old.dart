/*
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/provider/notifictionProvider.dart';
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
  bool isLoadingMore = false;
  TextEditingController searchController = TextEditingController();

  @override
  void initState() {
    print("init..");
    fToast = FToast();
    fToast.init(context);
    _scrollController.addListener(_scrollListener);
    _loadInboxData();
    // searchController.addListener(_searchNotifications);
    super.initState();
  }

  @override
  void dispose() {
    isSearchSubmitted = false;
    _scrollController.dispose();
    // searchController.removeListener(_searchNotifications);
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
    isSearchSubmitted
        ? context.read<NotificationProvider>().getSearchNotification(searchController.text.trim().toString(),fToast,context)
        : context
            .read<NotificationProvider>()
            .getNotification(fToast, currentPage,context)
            .then((_) {
            setState(() {
              currentPage++;
            });
          });
  }

  void _loadMoreData() {
    print("_loadMoreData");
    if (!isLoadingMore) {
      isLoadingMore = true;
      isSearchSubmitted
          ? context.read<NotificationProvider>().getSearchNotification(searchController.text.trim().toString(),fToast,context)
          : context
              .read<NotificationProvider>()
              .getNotification(fToast, currentPage,context)
              .then((_) {
              setState(() {
                currentPage++;
                isLoadingMore = false;
              });
            });
    }
  }

  void _searchNotifications() {
    print("_searchNotifications");
    String searchTerm = searchController.text;
    if (searchTerm.isNotEmpty) {
      context
          .read<NotificationProvider>()
          .getSearchNotification(searchTerm,fToast, context,)
          .then((_) {
        // Handle the search results
      });
      setState(() {
        isSearchSubmitted = true;
      });
      // Call the search method from NotificationProvider and update the UI accordingly

    } else {
      setState(() {
        isSearchSubmitted = false;
      });
      // Clear the search results and display all notifications
      _loadInboxData();
    }
  }


  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<NotificationProvider>();
    final inbox = provider.notificationResponse?.inbox ?? [];


    return Scaffold(
      backgroundColor: Colors.white,
      body: Stack(
        children: [
          Container(
            height: 180,
            width: double.infinity,
            color: Theme.of(context).primaryColor,
            // padding: const EdgeInsets.symmetric(vertical: 10),
            child: Image.asset(
              ImageConstant.studentBg,
              fit: BoxFit.cover,
              // height: 100,
            ),
          ),
          Positioned(
            child: Padding(
              padding: EdgeInsets.symmetric(vertical: statusBarHeight + 10),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      widget.isShow
                          ? IconButton(
                              onPressed: () {
                                Navigator.of(context).pop(true);
                              },
                              style: TextButton.styleFrom(
                                  padding: EdgeInsets.zero),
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
                        child: Padding(
                          padding: const EdgeInsets.symmetric(horizontal: 15),
                          child: TextFormField(
                            controller: searchController,
                            decoration: InputDecoration(
                              hintText: "Search Notifications",
                              hintStyle: const TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.w500,
                                  color: Colors.black),
                              border: OutlineInputBorder(
                                borderSide: BorderSide.none,
                                borderRadius: BorderRadius.circular(10),
                              ),
                              filled: true,
                              fillColor: const Color(0xff6BB0D2),
                              suffixIcon:  searchController.text != null && searchController.text.isNotEmpty ?
                              InkWell(
                                onTap: (){
                                  setState(() {
                                    searchController.clear();
                                    _loadInboxData();
                                  });
                                },
                                  child: const Icon(Icons.close,color: Colors.white,size: 30,)) : const Icon(
                                Icons.search,
                                color: Colors.white,
                                size: 30,
                              ),
                            ),
                            style: const TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 18,
                                color: Colors.black),
                            onChanged: (value) {
                              _searchNotifications();
                              // context.read<NotificationProvider>().searchTextChange(value);
                            },
                            onFieldSubmitted: (value) {
                              setState(() {
                                isSearchSubmitted = true;
                              });
                              _loadMoreData();
                            },
                          ),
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
                  isSearchSubmitted ?
                  inbox.isNotEmpty && inbox.length.toString().isNotEmpty
                      ? Expanded(
                    child: ListView.builder(
                        controller: _scrollController,
                        padding: const EdgeInsets.fromLTRB(0, 50, 0, 15),
                        shrinkWrap: true,
                        itemCount: inbox.length + 1,
                        itemBuilder: (context, index) {
                          if (index == inbox.length) {
                            if (currentPage <=
                                (provider.notificationResponse?.inbox?.length ??
                                    0) &&
                                !isLoadingMore) {
                              return  Padding(
                                padding: const EdgeInsets.all(8.0),
                                child: Center(
                                    child: CustomLoader()),
                              );
                            } else {
                              return const SizedBox.shrink();
                            }
                          }
                          final notification = inbox[index];
                          return InkWell(
                            onTap: () {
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
                                padding: const EdgeInsets.symmetric(
                                    vertical: 15, horizontal: 20),
                                child: Row(
                                  crossAxisAlignment:
                                  CrossAxisAlignment.start,
                                  mainAxisAlignment:
                                  MainAxisAlignment.start,
                                  children: [
                                    Container(
                                      height: 50,
                                      width: 50,
                                      decoration: BoxDecoration(
                                        borderRadius:
                                        BorderRadius.circular(25),
                                        image: notification
                                            .image
                                            .toString()
                                            .isNotEmpty &&
                                            notification.image != null
                                            ? DecorationImage(
                                            image: NetworkImage(
                                                notification
                                                    .image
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
                                            notification
                                                .user_name!
                                                .isNotEmpty &&
                                                notification
                                                    .user_name !=
                                                    null
                                                ? notification
                                                .user_name
                                                .toString()
                                                : "System Admin",
                                            style:  TextStyle(
                                                fontWeight:
                                                FontWeight.w500,
                                                fontSize: 18,
                                                color:notification.read_at != null && notification.read_at!.isNotEmpty ? Colors.black38 : Colors.black),
                                          ),
                                          const SizedBox(
                                            height: 3,
                                          ),
                                          notification
                                              .subject != null &&  notification
                                              .subject.toString().isNotEmpty ?  Text(
                                            notification
                                                .subject
                                                .toString(),
                                            style:  TextStyle(
                                                fontWeight:
                                                FontWeight.w500,
                                                fontSize: 16,
                                                color: notification.read_at != null && notification.read_at!.isNotEmpty ? Colors.black38 : Colors.black),
                                            maxLines:
                                            1, // Limit the text to two lines
                                            overflow: TextOverflow
                                                .ellipsis, // Add ellipsis if the text overflows
                                            softWrap: true,
                                          ) : Container(),
                                          const SizedBox(
                                            height: 3,
                                          ),
                                          Text(
                                            notification
                                                .message
                                                .toString(),
                                            style:  TextStyle(
                                                fontWeight:
                                                FontWeight.w400,
                                                fontSize: 14,
                                                color:notification.read_at != null && notification.read_at!.isNotEmpty ? Colors.black38 : Colors.black),
                                            maxLines:
                                            2, // Limit the text to two lines
                                            overflow: TextOverflow
                                                .ellipsis, // Add ellipsis if the text overflows
                                            softWrap: true,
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
                                          FormatedDate.getformatedDate(notification
                                              .created_at
                                              .toString()), //inbox[index].created_at.toString(),
                                          style:  TextStyle(
                                              fontSize: 16,
                                              fontWeight: FontWeight.w500,
                                              color: notification.read_at != null && notification.read_at!.isNotEmpty ? Colors.black38 : Colors.black),
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Image.asset(
                                          ImageConstant.notification_new,
                                          */
/*color:notification.read_at != null && notification.read_at!.isNotEmpty ? Theme.of(context).primaryColor.withOpacity(0.5) :Theme.of(context)
                                              .primaryColor,*//*

                                          height: 30,
                                        )
                                      ],
                                    ),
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
                      :
                  inbox.isNotEmpty && inbox.length.toString().isNotEmpty
                      ? Expanded(
                          child: ListView.builder(
                            controller: _scrollController,
                              padding: const EdgeInsets.fromLTRB(0, 50, 0, 15),
                              shrinkWrap: true,
                              itemCount: inbox.length + 1,
                              itemBuilder: (context, index) {
                                if (index == inbox.length) {
                                  if (currentPage <=
                                      (provider.notificationResponse?.inbox?.length ??
                                          0) &&
                                      !isLoadingMore) {
                                    return  Padding(
                                      padding: const EdgeInsets.all(8.0),
                                      child: Center(
                                          child: CustomLoader()),
                                    );
                                  } else {
                                    return const SizedBox.shrink();
                                  }
                                }
                                final notification = inbox[index];
                                return InkWell(
                                  onTap: () {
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
                                      padding: const EdgeInsets.symmetric(
                                          vertical: 15, horizontal: 20),
                                      child: Row(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        mainAxisAlignment:
                                            MainAxisAlignment.start,
                                        children: [
                                          Container(
                                            height: 50,
                                            width: 50,
                                            decoration: BoxDecoration(
                                              borderRadius:
                                                  BorderRadius.circular(25),
                                              image: notification
                                                          .image
                                                          .toString()
                                                          .isNotEmpty &&
                                                  notification.image != null
                                                  ? DecorationImage(
                                                      image: NetworkImage(
                                                          notification
                                                              .image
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
                                                  notification
                                                              .user_name!
                                                              .isNotEmpty &&
                                                      notification
                                                                  .user_name !=
                                                              null
                                                      ? notification
                                                          .user_name
                                                          .toString()
                                                      : "System Admin",
                                                  style:  TextStyle(
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      fontSize: 18,
                                                      color:notification.read_at != null && notification.read_at!.isNotEmpty ? Colors.black38 : Colors.black),
                                                ),
                                                const SizedBox(
                                                  height: 3,
                                                ),
                                                notification
                                                    .subject != null &&  notification
                                                    .subject.toString().isNotEmpty ?  Text(
                                                  notification
                                                      .subject
                                                      .toString(),
                                                  style:  TextStyle(
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      fontSize: 16,
                                                      color: notification.read_at != null && notification.read_at!.isNotEmpty ? Colors.black38 : Colors.black),
                                                  maxLines:
                                                      1, // Limit the text to two lines
                                                  overflow: TextOverflow
                                                      .ellipsis, // Add ellipsis if the text overflows
                                                  softWrap: true,
                                                ) : Container(),
                                                const SizedBox(
                                                  height: 3,
                                                ),
                                                Text(
                                                  notification
                                                      .message
                                                      .toString(),
                                                  style:  TextStyle(
                                                      fontWeight:
                                                          FontWeight.w400,
                                                      fontSize: 14,
                                                      color:notification.read_at != null && notification.read_at!.isNotEmpty ? Colors.black38 : Colors.black),
                                                  maxLines:
                                                      2, // Limit the text to two lines
                                                  overflow: TextOverflow
                                                      .ellipsis, // Add ellipsis if the text overflows
                                                  softWrap: true,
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
                                                FormatedDate.getformatedDate(notification
                                                    .created_at
                                                    .toString()), //inbox[index].created_at.toString(),
                                                style:  TextStyle(
                                                    fontSize: 16,
                                                    fontWeight: FontWeight.w500,
                                                    color: notification.read_at != null && notification.read_at!.isNotEmpty ? Colors.black38 : Colors.black),
                                              ),
                                              const SizedBox(
                                                height: 10,
                                              ),
                                              Image.asset(
                                                ImageConstant.notification_new,
                                               */
/* color:notification.read_at != null && notification.read_at!.isNotEmpty ? Theme.of(context).primaryColor.withOpacity(0.5) :Theme.of(context)
                                                    .primaryColor,*//*

                                                height: 30,
                                              )
                                            ],
                                          ),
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
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Future<void> _showNotificationDialog(BuildContext context, int index, NotificationProvider provider) async {
    await showDialog(
      context: context,
      builder: (BuildContext context) {
        return Dialog(
          backgroundColor: Colors.transparent,
          insetPadding: const EdgeInsets.symmetric(horizontal: 16),
          child: Container(
            height: MediaQuery.of(context).size.height * 1 / 2.5,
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
                          */
/*CircleAvatar(
                        radius: 25,
                        backgroundColor: Colors.grey,
                      ),*//*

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
                                      .user_name
                                      .toString(),
                                  style: const TextStyle(
                                    fontWeight: FontWeight.bold,
                                    fontSize: 18,
                                    color: Colors.white,
                                  ),
                                ),
                                const SizedBox(
                                  height: 5,
                                ),
                                Text(
                                  provider.notificationResponse!.inbox![index]
                                      .subject
                                      .toString(),
                                  style: const TextStyle(
                                    fontWeight: FontWeight.bold,
                                    fontSize: 18,
                                    color: Colors.white,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                    Padding(
                      padding: const EdgeInsets.all(20),
                      child: Text(
                        provider.notificationResponse!.inbox![index].message
                            .toString(),
                        style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w400,
                            color: Colors.black),
                      ),
                    ),
                  ],
                ),
                Positioned(
                  top: 5,
                  right: 3,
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
                                          AttachmentFileScreen(url: url, isShow: true,)));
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
*/
