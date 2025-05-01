import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/provider/Student/StudentLibraryProvider.dart';
import 'package:provider/provider.dart';

class BookRequestScreen extends StatefulWidget {
   BookRequestScreen({Key? key,required this.uniq_id}) : super(key: key);
  String uniq_id;

  @override
  State<BookRequestScreen> createState() => _BookRequestScreenState();
}

class _BookRequestScreenState extends State<BookRequestScreen> {
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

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
                 IconButton(
                    onPressed: () {
                      Navigator.of(context).pop(true);
                    },
                    style: TextButton.styleFrom(padding: EdgeInsets.zero),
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
                  ),
                  Expanded(
                    child: Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 15),
                      child: SizedBox(
                        height: 50,
                        child: TextFormField(
                          decoration: InputDecoration(
                            hintText: "Search Book",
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
                            suffixIcon: const Icon(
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
                            /*context
                                .read<StudentMailInboxProvider>()
                                .searchTextChange(value);*/
                          },
                          onFieldSubmitted: (value) {
                            // context.read<StudentMailInboxProvider>().searchTextSubmit(true);
                            setState(() {});
                            // isSearchSubmitted = true;
                          },
                        ),
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(
                height: 15,
              ),
              const Padding(
                padding: EdgeInsets.only(left: 15),
                child: Text(
                  "Requested Books",
                  style: TextStyle(
                      fontSize: 26,
                      fontWeight: FontWeight.w700,
                      color: Colors.white),
                ),
              ),
              FutureBuilder(
                future: context.read<StudentLibraryProvider>().getBookRequest(widget.uniq_id, fToast,context),
                builder: (context,snapshot){
                  if (snapshot.connectionState == ConnectionState.waiting) {
                    // display a loader while data is being fetched
                    return Expanded(
                      child:  Center(
                        child: CustomLoader(),
                      ),
                    );
                  } else if (snapshot.hasError) {
                    // handle error
                    return Center(
                      child: Text('Error: ${snapshot.error}'),
                    );
                  }else{
                    final books = snapshot.data!.bookWishList;
                 return   books != null && books.isNotEmpty ? ListView.builder(
                      shrinkWrap: true,
                      itemCount: books.length,
                      itemBuilder: (context,index){
                        return const Text("data");
                      },
                    ) : Column(
                      children: [
                        const SizedBox(
                          height: 150,
                        ),
                        Center(
                          child: Column(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Image.asset(
                                ImageConstant.no_content,
                                height: 150,
                              ),
                              const Text(
                                "No Books Available",
                                style: TextStyle(
                                    fontWeight: FontWeight.w400,
                                    fontSize: 14,
                                    color: Colors.black54),
                              ),
                            ],
                          ),
                        ),
                      ],
                    );

                  }
                },),

            ],
          ),
        ),
      ),
    );
  }
}
