// ignore_for_file: prefer_const_constructors

import 'dart:io';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:flutter_debouncer/flutter_debouncer.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/sendNotificationScreen.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/provider/Student/studentMailInboxProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../constant/color/colorConstant.dart';
import '../../../constant/data/teacherRepository.dart';
import '../../../constant/toast.dart';
import '../../../models/permissionCheck/PermissionCheckResponse.dart';
import '../../../models/student/StudentSentResponse.dart';
import '../../../provider/notifictionProvider.dart';
import '../../login/loginScreen.dart';

class MailScreen extends StatefulWidget {
  MailScreen({required this.isShow});

  bool isShow;

  @override
  State<MailScreen> createState() => _MailScreenState();
}

class _MailScreenState extends State<MailScreen> {
  late FToast fToast;
  bool isSearchSubmitted = false;
  final ScrollController _scrollController = ScrollController();
  int currentPage = 1;
  int currentPageSent = 1;
  bool isLoadingMore = false;
  TextEditingController searchController = TextEditingController();
  bool isLoading = false;
  final Debouncer _debouncer = Debouncer();
  String? userType;
  bool isInbox = true;
  TeacherRepository teacherRepository = TeacherRepository();
  PermissionCheckResponse? _permissionCheckResponse;
  bool isEmailShow = false;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    _scrollController.addListener(_scrollListener);
    _loadInboxData();
    checkPermission();
    token();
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

  token() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();

    userType = sharedPreferences.getString(ServiceConstant.userType);
  }

  void _loadInboxData() {
    setState(() {
      isLoading = true;
      print("loadiing>>${isLoading}");
    });

    if (isSearchSubmitted) {
      context
          .read<StudentMailInboxProvider>()
          .getSearchInboxMail(searchController.text.toString(), fToast, context)
          .then((value) {
        setState(() {
          isLoading = false;
          print("loadiing<<<${isLoading}");
        });
      });
    } else {
      context
          .read<StudentMailInboxProvider>()
          .getInboxMail(fToast, currentPage, context)
          .then((_) {
        setState(() {
          currentPage++;
          isLoading = false;
        });
      });
    }
  }

  void _loadSentData() {
    setState(() {
      isLoading = true;
      print("loadiing>>${isLoading}");
    });

    if (isSearchSubmitted) {
      context
          .read<StudentMailInboxProvider>()
          .getSearchSentMail(searchController.text.toString(), fToast, context)
          .then((value) {
        setState(() {
          isLoading = false;
          print("loadiing<<<${isLoading}");
        });
      });
    } else {
      context
          .read<StudentMailInboxProvider>()
          .getSentMail(fToast, currentPageSent, context)
          .then((_) {
        setState(() {
          currentPageSent++;
          isLoading = false;
        });
      });
    }
  }

  void _loadMoreData() {
    if (!isLoadingMore) {
      isLoadingMore = true;
      if (isInbox) {
        isSearchSubmitted
            ? context.read<StudentMailInboxProvider>().getSearchInboxMail(
                searchController.text.toString(), fToast, context)
            : context
                .read<StudentMailInboxProvider>()
                .getInboxMail(fToast, currentPage, context)
                .then((_) {
                setState(() {
                  currentPage++;
                  isLoadingMore = false;
                });
              });
      } else {
        isSearchSubmitted
            ? context.read<StudentMailInboxProvider>().getSearchSentMail(
                searchController.text.toString(), fToast, context)
            : context
                .read<StudentMailInboxProvider>()
                .getSentMail(fToast, currentPageSent, context)
                .then((_) {
                setState(() {
                  currentPageSent++;
                  isLoadingMore = false;
                });
              });
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<StudentMailInboxProvider>();
    final inbox = provider.inboxResponse?.inbox ?? [];
    final sent = provider.sentResponse?.inbox ?? [];

    return Container(
      height: double.infinity,
      width: double.infinity,
      decoration: BoxDecoration(
        image: DecorationImage(
            image: AssetImage(ImageConstant.newBackGroundImage),
            fit: BoxFit.cover),
      ),
      child: Scaffold(
          backgroundColor: Colors.transparent,
          resizeToAvoidBottomInset: false,
          body: Padding(
            padding: EdgeInsets.fromLTRB(0, statusBarHeight + 10, 10, 10),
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
                      child: Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 15),
                        child: SizedBox(
                          height: 50,
                          child: TextFormField(
                            controller: searchController,
                            decoration: InputDecoration(
                              hintText: "Search Mail",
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
                              suffixIcon: searchController.text != null &&
                                      searchController.text.isNotEmpty
                                  ? InkWell(
                                      onTap: () {
                                        setState(() {
                                          isSearchSubmitted = false;
                                          searchController.clear();
                                          if (isInbox) {
                                            _loadInboxData();
                                          } else {
                                            _loadSentData();
                                          }
                                        });
                                      },
                                      child: const Icon(
                                        Icons.close,
                                        color: Colors.white,
                                        size: 30,
                                      ))
                                  : const Icon(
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
                              _debouncer.debounce(Duration(milliseconds: 500),
                                  () {
                                FocusScope.of(context).unfocus();
                                setState(() {
                                  isSearchSubmitted = true;
                                });
                                if (isInbox) {
                                  _loadInboxData();
                                } else {
                                  _loadSentData();
                                }
                              });
                            },
                            onFieldSubmitted: (value) {
                              /* setState(() {});
                            isSearchSubmitted = true;
                            _loadInboxData()  ;*/
                            },
                          ),
                        ),
                      ),
                    ),
                  ],
                ),
                const SizedBox(
                  height: 10,
                ),
                Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Row(
                    children: [
                      InkWell(
                        onTap: () {
                          setState(() {
                            isInbox = true;
                          });
                          _loadInboxData();
                        },
                        child: Container(
                          decoration: BoxDecoration(
                            color: ColorConstant.btnColor,
                            borderRadius: BorderRadius.circular(20),
                          ),
                          padding: const EdgeInsets.symmetric(
                              horizontal: 15, vertical: 8),
                          child: Text(
                            "Inbox",
                            style: TextStyle(
                                fontSize: 20,
                                fontWeight: FontWeight.w700,
                                color: Colors.white),
                          ),
                        ),
                      ),
                      SizedBox(
                        width: 20,
                      ),
                      /*If user type is teacher then only show sent
                      * As per Wadut sir it should be same as floating button
                      * */
                      if(isEmailShow)
                        InkWell(
                        onTap: () {
                          setState(() {
                            isInbox = false;
                          });
                          _loadSentData();
                        },
                        child: Container(
                          decoration: BoxDecoration(
                            color: ColorConstant.btnColor,
                            borderRadius: BorderRadius.circular(20),
                          ),
                          padding: const EdgeInsets.symmetric(
                              horizontal: 15, vertical: 8),
                          child: Text(
                            "Sent",
                            style: TextStyle(
                                fontSize: 20,
                                fontWeight: FontWeight.w700,
                                color: Colors.white),
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
                isLoading == false
                    ? isSearchSubmitted
                        ? (isInbox
                                ? inbox.isNotEmpty &&
                                    inbox.length.toString().isNotEmpty
                                : sent.isNotEmpty &&
                                    sent.length.toString().isNotEmpty)
                            ? Expanded(
                                child: ListView.builder(
                                    controller: _scrollController,
                                    padding:
                                        const EdgeInsets.fromLTRB(8, 50, 8, 15),
                                    shrinkWrap: true,
                                    itemCount: isInbox
                                        ? inbox.length
                                        : sent.length + 1,
                                    itemBuilder: (context, index) {
                                      if (index ==
                                          (isInbox
                                              ? inbox.length
                                              : sent.length)) {
                                        if (currentPage <=
                                                (provider.inboxResponse?.inbox
                                                        ?.length ??
                                                    0) &&
                                            !isLoadingMore) {
                                          return Padding(
                                            padding: const EdgeInsets.all(8.0),
                                            child:
                                                Center(child: CustomLoader()),
                                          );
                                        } else {
                                          return const SizedBox.shrink();
                                        }
                                      }

                                      final message = inbox[index];
                                      return InkWell(
                                        onTap: () {
                                          if (isInbox) {
                                            if (message.read_at == "") {
                                              String date = DateFormat(
                                                  'yyyy-MM-dd HH:mm:ss')
                                                  .format(DateTime.now());
                                              context
                                                  .read<NotificationProvider>()
                                                  .sentReadAt(
                                                  fToast,
                                                  inbox[index].type!,
                                                  inbox[index].id!,
                                                  {"read_at": date},
                                                  context)
                                                  .then((value) {
                                                setState(() {
                                                  inbox[index].read_at = date;
                                                });
                                              });
                                            }
                                          }
                                          _showMessageDialog(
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
                                                vertical: 15, horizontal: 10),
                                            child: Row(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              mainAxisAlignment:
                                                  MainAxisAlignment.start,
                                              children: [
                                                Container(
                                                  height: 60,
                                                  width: 60,
                                                  decoration: BoxDecoration(
                                                    borderRadius:
                                                        BorderRadius.circular(
                                                            30),
                                                    image: (isInbox
                                                            ? message.image
                                                                    .toString()
                                                                    .isNotEmpty &&
                                                                message.image !=
                                                                    null
                                                            : sent[index]
                                                                    .image
                                                                    .toString()
                                                                    .isNotEmpty &&
                                                                sent[index]
                                                                        .image !=
                                                                    null)
                                                        ? DecorationImage(
                                                            image: NetworkImage(
                                                              isInbox
                                                                  ? message
                                                                      .image
                                                                      .toString()
                                                                  : sent[index]
                                                                      .image
                                                                      .toString(),
                                                            ),
                                                            fit: BoxFit.cover)
                                                        : DecorationImage(
                                                            image: AssetImage(
                                                                ImageConstant
                                                                    .student),
                                                            fit: BoxFit.cover),
                                                  ),
                                                  // backgroundColor: Colors.grey,
                                                ),
                                                const SizedBox(
                                                  width: 5,
                                                ),
                                                Flexible(
                                                  flex: 5,
                                                  child: Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .start,
                                                    children: [
                                                      Text(
                                                        isInbox
                                                            ? message.user_name
                                                                .toString()
                                                            : sent[index]
                                                                .user_name
                                                                .toString(),
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            fontSize: 18,
                                                            color: message
                                                                    .read_at!
                                                                    .isEmpty
                                                                ? Colors.black
                                                                : Colors
                                                                    .black54),
                                                      ),
                                                      const SizedBox(
                                                        height: 3,
                                                      ),
                                                      Text(
                                                        isInbox
                                                            ? message.subject
                                                                .toString()
                                                            : sent[index]
                                                                .subject
                                                                .toString(),
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            fontSize: 16,
                                                            color: message
                                                                    .read_at!
                                                                    .isEmpty
                                                                ? Colors.black
                                                                : Colors
                                                                    .black54),
                                                        maxLines: 1,
                                                        // Limit the text to two lines
                                                        overflow: TextOverflow
                                                            .ellipsis,
                                                        // Add ellipsis if the text overflows
                                                        softWrap: true,
                                                      ),
                                                      const SizedBox(
                                                        height: 3,
                                                      ),
                                                      Text(
                                                        isInbox
                                                            ? message.message
                                                                .toString()
                                                            : sent[index]
                                                                .message
                                                                .toString(),
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            fontSize: 14,
                                                            color: (isInbox
                                                                    ? message
                                                                        .read_at!
                                                                        .isEmpty
                                                                    : sent[index]
                                                                        .read_at!
                                                                        .isEmpty)
                                                                ? Colors.black
                                                                : Colors
                                                                    .black54),
                                                        maxLines: 2,
                                                        // Limit the text to two lines
                                                        overflow: TextOverflow
                                                            .ellipsis,
                                                        // Add ellipsis if the text overflows
                                                        softWrap: true, //
                                                      ),
                                                    ],
                                                  ),
                                                ),
                                                const Spacer(),
                                                const Spacer(),
                                                Column(
                                                  // mainAxisAlignment:
                                                  //     MainAxisAlignment
                                                  //         .spaceBetween,
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.end,
                                                  children: [
                                                    Text(
                                                      FormatedDate
                                                          .getformatedDate(isInbox
                                                              ? message
                                                                  .created_at
                                                                  .toString()
                                                              : sent[index]
                                                                  .created_at
                                                                  .toString()),
                                                      style: TextStyle(
                                                          fontSize: 16,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: (isInbox
                                                                  ? message
                                                                      .read_at!
                                                                      .isEmpty
                                                                  : sent[index]
                                                                      .read_at!
                                                                      .isEmpty)
                                                              ? Colors.black
                                                              : Colors.black38),
                                                    ),
                                                    const SizedBox(
                                                      height: 10,
                                                    ),
                                                    Image.asset(
                                                      (isInbox
                                                              ? message.type ==
                                                                  'sms'
                                                              : sent[index]
                                                                      .type ==
                                                                  'sms')
                                                          ? ImageConstant
                                                              .sms_icon
                                                          : ImageConstant
                                                              .email_icon,
                                                      color: (isInbox
                                                              ? message.read_at!
                                                                  .isEmpty
                                                              : sent[index]
                                                                  .read_at!
                                                                  .isEmpty)
                                                          ? Theme.of(context)
                                                              .primaryColor
                                                          : Theme.of(context)
                                                              .primaryColor
                                                              .withOpacity(0.5),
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
                            : Column(
                                children: [
                                  const SizedBox(
                                    height: 150,
                                  ),
                                  Center(
                                    child: Column(
                                      mainAxisAlignment:
                                          MainAxisAlignment.center,
                                      children: [
                                        Image.asset(
                                          ImageConstant.no_email,
                                          height: 150,
                                        ),
                                        const Text(
                                          "No Email or Message Available",
                                          style: TextStyle(
                                              fontWeight: FontWeight.w400,
                                              fontSize: 14,
                                              color: Colors.black54),
                                        ),
                                      ],
                                    ),
                                  ),
                                ],
                              )
                        : (isInbox
                                ? inbox.length != 0 &&
                                    inbox.length.toString().isNotEmpty
                                : sent.length != 0 &&
                                    sent.length.toString().isNotEmpty)
                            ? Expanded(
                                child: ListView.builder(
                                    controller: _scrollController,
                                    padding:
                                        const EdgeInsets.fromLTRB(8, 50, 8, 15),
                                    shrinkWrap: true,
                                    itemCount: isInbox
                                        ? inbox.length
                                        : sent.length + 1,
                                    itemBuilder: (context, index) {
                                      if (index ==
                                          (isInbox
                                              ? inbox.length
                                              : sent.length)) {
                                        if (currentPage <=
                                                ((isInbox
                                                        ? provider.inboxResponse
                                                            ?.inbox?.length
                                                        : provider.sentResponse
                                                            ?.inbox?.length) ??
                                                    0) &&
                                            !isLoadingMore) {
                                          return Padding(
                                            padding: const EdgeInsets.all(8.0),
                                            child:
                                                Center(child: CustomLoader()),
                                          );
                                        } else {
                                          return const SizedBox.shrink();
                                        }
                                      }

                                      final message = inbox[index];
                                      return InkWell(
                                        onTap: () {
                                          if (isInbox) {
                                            String date = DateFormat(
                                                    'yyyy-MM-dd HH:mm:ss')
                                                .format(DateTime.now());
                                            context
                                                .read<NotificationProvider>()
                                                .sentReadAt(
                                                    fToast,
                                                    inbox[index].type!,
                                                    inbox[index].id!,
                                                    {"read_at": date},
                                                    context)
                                                .then((value) {
                                              setState(() {
                                                inbox[index].read_at = date;
                                              });
                                            });
                                          }
                                          _showMessageDialog(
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
                                                vertical: 15, horizontal: 10),
                                            child: Row(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              mainAxisAlignment:
                                                  MainAxisAlignment.start,
                                              children: [
                                                Container(
                                                  height: 60,
                                                  width: 60,
                                                  decoration: BoxDecoration(
                                                    borderRadius:
                                                        BorderRadius.circular(
                                                            30),
                                                    image: (isInbox
                                                            ? message.image
                                                                    .toString()
                                                                    .isNotEmpty &&
                                                                message.image !=
                                                                    null
                                                            : sent[index]
                                                                    .image
                                                                    .toString()
                                                                    .isNotEmpty &&
                                                                sent[index]
                                                                        .image !=
                                                                    null)
                                                        ? DecorationImage(
                                                            image: NetworkImage(
                                                              isInbox
                                                                  ? message
                                                                      .image
                                                                      .toString()
                                                                  : sent[index]
                                                                      .image
                                                                      .toString(),
                                                            ),
                                                            fit: BoxFit.cover)
                                                        : DecorationImage(
                                                            image: AssetImage(
                                                                ImageConstant
                                                                    .student),
                                                            fit: BoxFit.cover),
                                                  ),
                                                  // backgroundColor: Colors.grey,
                                                ),
                                                const SizedBox(
                                                  width: 5,
                                                ),
                                                Expanded(
                                                  flex: 5,
                                                  child: Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .start,
                                                    children: [
                                                      Text(
                                                        isInbox
                                                            ? message.user_name
                                                                .toString()
                                                            : sent[index]
                                                                .user_name
                                                                .toString(),
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            fontSize: 18,
                                                            color: (isInbox
                                                                    ? message
                                                                        .read_at!
                                                                        .isEmpty
                                                                    : sent[index]
                                                                        .read_at!
                                                                        .isEmpty)
                                                                ? Colors.black
                                                                : Colors
                                                                    .black54),
                                                      ),
                                                      const SizedBox(
                                                        height: 3,
                                                      ),
                                                      Text(
                                                        isInbox
                                                            ? message.subject
                                                                .toString()
                                                            : sent[index]
                                                                .subject
                                                                .toString(),
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            fontSize: 16,
                                                            color: (isInbox
                                                                    ? message
                                                                        .read_at!
                                                                        .isEmpty
                                                                    : sent[index]
                                                                        .read_at!
                                                                        .isEmpty)
                                                                ? Colors.black
                                                                : Colors
                                                                    .black54),
                                                        maxLines: 1,
                                                        // Limit the text to two lines
                                                        overflow: TextOverflow
                                                            .ellipsis,
                                                        // Add ellipsis if the text overflows
                                                        softWrap: true,
                                                      ),
                                                      const SizedBox(
                                                        height: 3,
                                                      ),
                                                      Text(
                                                        isInbox
                                                            ? message.message
                                                                .toString()
                                                            : sent[index]
                                                                .message
                                                                .toString(),
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            fontSize: 14,
                                                            color: (isInbox
                                                                    ? message
                                                                        .read_at!
                                                                        .isEmpty
                                                                    : sent[index]
                                                                        .read_at!
                                                                        .isEmpty)
                                                                ? Colors.black
                                                                : Colors
                                                                    .black54),
                                                        maxLines: 2,
                                                        // Limit the text to two lines
                                                        overflow: TextOverflow
                                                            .ellipsis,
                                                        // Add ellipsis if the text overflows
                                                        softWrap: true, //
                                                      ),
                                                    ],
                                                  ),
                                                ),
                                                // const Spacer(),
                                                const Spacer(),
                                                Expanded(
                                                  flex: 2,
                                                  child: Column(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment.end,
                                                    children: [
                                                      Text(
                                                        FormatedDate
                                                            .getformatedDate(isInbox
                                                                ? message
                                                                    .created_at
                                                                    .toString()
                                                                : sent[index]
                                                                    .created_at
                                                                    .toString()),
                                                        style: TextStyle(
                                                            fontSize: 16,
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            color: (isInbox
                                                                    ? message
                                                                        .read_at!
                                                                        .isEmpty
                                                                    : sent[index]
                                                                        .read_at!
                                                                        .isEmpty)
                                                                ? Colors.black
                                                                : Colors
                                                                    .black38),
                                                      ),
                                                      const SizedBox(
                                                        height: 10,
                                                      ),
                                                      Image.asset(
                                                        (isInbox
                                                                ? message
                                                                        .type ==
                                                                    'sms'
                                                                : sent[index]
                                                                        .type ==
                                                                    'sms')
                                                            ? ImageConstant
                                                                .sms_icon
                                                            : ImageConstant
                                                                .email_icon,
                                                        color: (isInbox
                                                                ? message
                                                                    .read_at!
                                                                    .isEmpty
                                                                : sent[index]
                                                                    .read_at!
                                                                    .isEmpty)
                                                            ? Theme.of(context)
                                                                .primaryColor
                                                            : Theme.of(context)
                                                                .primaryColor
                                                                .withOpacity(
                                                                    0.5),
                                                        height: 30,
                                                      )
                                                    ],
                                                  ),
                                                ),
                                              ],
                                            ),
                                          ),
                                        ),
                                      );
                                    }),
                              )
                            : Column(
                                children: [
                                  const SizedBox(
                                    height: 150,
                                  ),
                                  Center(
                                    child: Column(
                                      mainAxisAlignment:
                                          MainAxisAlignment.center,
                                      children: [
                                        Image.asset(
                                          ImageConstant.no_email,
                                          height: 150,
                                        ),
                                        const Text(
                                          "No Email or Message Available",
                                          style: TextStyle(
                                              fontWeight: FontWeight.w400,
                                              fontSize: 14,
                                              color: Colors.black54),
                                        ),
                                      ],
                                    ),
                                  ),
                                ],
                              )
                    : Expanded(child: Center(child: CustomLoader())),
              ],
            ),
          ),
          floatingActionButton: isEmailShow
              ? FloatingActionButton(
                  backgroundColor: const Color(0xff0086C8),
                  onPressed: () {
                    Navigator.push(
                        context,
                        CustomRoute(
                            builder: (context) => InboxDetailsScreen()));
                  },
                  child: Icon(
                    Icons.add,
                    size: 40,
                  ),
                )
              : Container()),
    );
  }

  Future<void> _showMessageDialog(BuildContext context, int index,
      StudentMailInboxProvider provider) async {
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
                          /*CircleAvatar(
                        radius: 25,
                        backgroundColor: Colors.grey,
                      ),*/
                          Container(
                            height: 50,
                            width: 50,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(25),
                              border: Border.all(color: Colors.white, width: 2),
                              color: Colors.grey,
                              image: (isInbox
                                      ? provider.inboxResponse!.inbox![index]
                                              .image
                                              .toString()
                                              .isNotEmpty &&
                                          provider.inboxResponse!.inbox![index]
                                                  .image !=
                                              null
                                      : provider
                                              .sentResponse!.inbox![index].image
                                              .toString()
                                              .isNotEmpty &&
                                          provider.sentResponse!.inbox![index]
                                                  .image !=
                                              null)
                                  ? DecorationImage(
                                      image: NetworkImage(isInbox
                                          ? provider.inboxResponse!
                                              .inbox![index].image
                                              .toString()
                                          : provider
                                              .sentResponse!.inbox![index].image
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
                                AutoSizeText(
                                  (isInbox
                                              ? provider.inboxResponse!
                                                  .inbox![index].type
                                              : provider.sentResponse!
                                                  .inbox![index].type) ==
                                          'sms'
                                      ? (isInbox
                                          ? provider.inboxResponse!
                                              .inbox![index].user_name
                                              .toString()
                                          : provider.sentResponse!.inbox![index]
                                              .user_name
                                              .toString())
                                      : (isInbox
                                          ? provider
                                              .inboxResponse!.inbox![index].from
                                              .toString()
                                          : provider
                                              .sentResponse!.inbox![index].from
                                              .toString()),
                                  style: const TextStyle(
                                    fontWeight: FontWeight.bold,
                                    fontSize: 18,
                                    color: Colors.white,
                                  ),
                                  maxLines: 1,
                                ),
                                const SizedBox(
                                  height: 5,
                                ),
                                Text(
                                  (isInbox
                                      ? provider
                                          .inboxResponse!.inbox![index].subject
                                          .toString()
                                      : provider
                                          .sentResponse!.inbox![index].subject
                                          .toString()),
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
                    Expanded(
                      child: Padding(
                        padding: const EdgeInsets.only(
                            top: 20, left: 20, right: 20, bottom: 40),
                        child: SingleChildScrollView(
                          child: Text(
                            (isInbox
                                ? provider.inboxResponse!.inbox![index].message
                                    .toString()
                                : provider.sentResponse!.inbox![index].message
                                    .toString()),
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w400,
                                color: Colors.black),
                          ),
                        ),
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
                        FormatedDate.getDetailDate(isInbox
                            ? provider.inboxResponse!.inbox![index].created_at
                                .toString()
                            : provider.sentResponse!.inbox![index].created_at
                                .toString()),
                        style: const TextStyle(
                            fontWeight: FontWeight.w400,
                            fontSize: 14,
                            color: Colors.white54),
                      )),
                ),
                (isInbox ? provider.inboxResponse!.inbox![index].attachment!
                            .toString()
                            .isNotEmpty &&
                        provider.inboxResponse!.inbox![index] != null : provider.sentResponse!.inbox![index].attachment!
                    .toString()
                    .isNotEmpty &&
                    provider.sentResponse!.inbox![index] != null)
                    ? Positioned(
                        bottom: 5,
                        right: 0,
                        left: 0,
                        child: Padding(
                          padding: const EdgeInsets.symmetric(horizontal: 90),
                          child: ElevatedButton(
                            style: ElevatedButton.styleFrom(
                                backgroundColor: const Color(0xff0086C8)),
                            onPressed: () async {
                              String url = isInbox ? provider
                                  .inboxResponse!.inbox![index].attachment
                                  .toString() : provider
                                  .sentResponse!.inbox![index].attachment
                                  .toString();
                              // Navigator.pop(context,true);2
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

  Future<PermissionCheckResponse?> checkPermission() async {
    Map result = await teacherRepository.checkPermission(context, "email-send");

    print("checkPermission result in provider >>>${result.toString()}");

    if (!result['isError']) {
      PermissionCheckResponse response = result['value'];

      if (response != null) {
        _permissionCheckResponse = response;
      }

      if (response.rolePermissionList![0].status == "0") {
          isEmailShow = false;
      } else {
          isEmailShow = true;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    setState(() {});
    return _permissionCheckResponse;
  }
}
