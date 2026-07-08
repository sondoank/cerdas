<?php
use App\Helpers\WhatsappHelper;
$res = WhatsappHelper::send(217, '6287885072323', 'Testing from AI');
echo "Status: " . $res->status() . "\n";
echo "Body: " . $res->body() . "\n";
