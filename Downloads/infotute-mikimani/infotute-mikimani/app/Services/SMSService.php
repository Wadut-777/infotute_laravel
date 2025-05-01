<?php
/**
 * Created by PhpStorm.
 * User: AbinashSIQES
 * Date: 27-12-2018
 * Time: 11:45
 */

namespace App\Services;
use GuzzleHttp\Client;

class SMSService{

    public static function sendCustomSMS($numbers, $message){
//        $apiKey     = urlencode('d4d25a06b59ec720');
        $sender     = urlencode('INFTUT');
        $url        = 'http://apps.vibgyortel.in/apps/sendsms.jsp';

        //GET start
        $client = new Client(['base_uri'=>$url]);
        $request = $client->request("GET", '',['query' =>
            [
                'user'      =>  "apexaspire",
                'password'  =>  "Digic0m@123",
                'mobiles'   =>  $numbers,
                'sms'       =>  $message,
                'group'       =>  -1,
                'senderid'  =>  $sender
            ]
        ]);
        //GET end

        //POST start
        /*$client = new Client(['base_uri' => $url]);
        $response = $client->request('POST', '', ['form_params' => [
            'apikey'    => $apiKey,
            'mobiles'   => $numbers,
            'sms'       => $message,
        ]]);*/
        //POST end


    }
}
