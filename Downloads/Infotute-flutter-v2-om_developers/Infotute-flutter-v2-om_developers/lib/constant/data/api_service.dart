/*


import 'package:dio/dio.dart' hide Headers;
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/models/GetCodeResponse.dart';
import 'package:infotute_app/models/LoginResponse.dart';
import 'package:retrofit/http.dart';

part 'api_service.g.dart';

 const GetCodeResponse response = const GetCodeResponse();
final String baseUrl = 'https://api.example.com/';

// @RestApi(baseUrl:  response.institute!.url!)
@RestApi(baseUrl: ServiceConstant.BASEURL)
abstract class ApiServices {
  factory ApiServices(Dio dio, {String baseUrl}) = _ApiServices;

/GETCODE
  @GET(ServiceConstant.CODE)
  @FormUrlEncoded()
  Future<GetCodeResponse> getCode();*//*




  //Login
  @POST(ServiceConstant.LOGIN)
  @FormUrlEncoded()
  Future<LoginResponse> login(
      @Field("username") String userName,
      @Field("password") String password,
      );
}*/
