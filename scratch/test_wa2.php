<?php
$res = \App\Helpers\WhatsappHelper::send(217, '6287885072323', 'Testing from AI');
if(is_a($res, \Illuminate\Http\JsonResponse::class)) {
   echo "JSON: " . $res->getContent() . "\n";
} else {
   echo "Status: " . $res->status() . "\n";
   echo "Body: " . $res->body() . "\n";
}
