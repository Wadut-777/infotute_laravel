import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';

class SearchWidget{
  static Widget searchWidget(BuildContext context,String hint,TextEditingController searchController, String searchText, VoidCallback onClear,void Function(String) onChanged,void Function(String) onSubmitted ){
    return SizedBox(
      width: MediaQuery.sizeOf(context).width - 30,
      height: 55,
      child: TextFormField(
        controller: searchController,
        decoration: InputDecoration(
          hintText: hint,
          fillColor: const Color(0xff7BB8DC),
          hintStyle: const TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w500,
              color: Colors.black),
          border: OutlineInputBorder(
            borderSide: BorderSide.none,
            borderRadius: BorderRadius.circular(10),
          ),
          filled: true,
          prefixIcon: const Icon(
            Icons.search,
            color: Colors.white,
            size: 30,
          ),
          suffixIcon: searchText.isNotEmpty
              ? InkWell(
            onTap: onClear,
            child: const Icon(Icons.close),
          )
              : null,
        ),
        style: const TextStyle(
            fontWeight: FontWeight.w500,
            fontSize: 18,
            color: Colors.black),
        onChanged: (value) {
          onChanged(value);
        },
        onFieldSubmitted: (value) {
          onSubmitted(value);
        },
      ),
    );
  }
}