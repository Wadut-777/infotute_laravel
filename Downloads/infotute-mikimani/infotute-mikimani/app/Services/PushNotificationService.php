<?php
/**
 * Created by PhpStorm.
 * User: AbinashSIQES
 * Date: 27-12-2018
 * Time: 11:45
 */

namespace App\Services;


class PushNotificationService{

    public static function send($registration_ids, $title,$body,$module=null,$sub_module=null,$sub_module_id=null,$notification_id=null){
//        dd($registration_ids);
        $json_data =   array (
            'registration_ids' => $registration_ids,
            "priority"=>"high",
            "notification"=>[
                "body"  =>  $body,
                "title" =>  $title,
                "image" =>  "",
                "icon"  =>  "newlogo"
            ],
            'click_action' =>   [
                'module'    =>  $module,
                'sub_module'    =>  $sub_module,
                'sub_module_id'    =>  $sub_module_id,
                'notification_id'    =>  $notification_id,
            ]
        );
        $data = json_encode($json_data);
//FCM API end-point
        $url = 'https://fcm.googleapis.com/fcm/send';
//api_key in Firebase Console -> Project Settings -> CLOUD MESSAGING -> Server key
        $server_key = "AAAA7hTsat0:APA91bHoUMYxMm4IAdJk7UYKlp_Z9SQ3VHUfZJz155DlMQpooiCpvLcSdbwit2I8SI9868Ecw017s6gyVH_zdv6QIrcZ4kdIG2aRkIVz5VcnvRC_ndBjXhdCcwc1lVV8OjsEIwywnsJj";
//header with content_type api key
        $headers = array(
            'Content-Type:application/json',
            'Authorization:key='.$server_key
        );
//CURL request to route notification to FCM connection server (provided by Google)
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
//        dd($result);
        if ($result === FALSE) {
            die('Oops! FCM Send Error: ' . curl_error($ch));
        }
        else{
            print ('success');
        }
        curl_close($ch);

    }
}
