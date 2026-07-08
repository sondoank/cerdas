<?php
namespace App\Helpers;

class OpenAI
{
    public static function chat($phone, $input, $prompt)
    {
        $payload = [
            "userId" => $phone,
            "userMessage" => $input,
            "prompt" => $prompt,
            "newSession" => false
        ];

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_PORT => "3511",
            CURLOPT_URL => "http://127.0.0.1:3511/chat",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json"            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            return $response;
        }
    }
}
