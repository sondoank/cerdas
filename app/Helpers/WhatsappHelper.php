<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;

class WhatsappHelper
{
    // send
    public static function send($token, $phone, $message, $file = null)
    {
        $dataWa = [
            'token' => $token,
            'message' => $message,
            'phone' => $phone,
        ];
        
        if ($file) {
            $dataWa['file_url'] = $file;
        }

        $response = NewWa::send($dataWa);
        
        return json_decode($response);
    }

    public static function sendImage($token, $phone, $message, $file)
    {
        $dataWa = [
            'token' => $token,
            'message' => $message,
            'phone' => $phone,
            'file_url' => $file,
        ];

        $response = NewWa::send($dataWa);
        
        return json_decode($response);
    }
}
