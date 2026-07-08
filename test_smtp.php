<?php

$host = 'smtp-relay.brevo.com';
$port = 587;
$username = 'a2622b001@smtp-brevo.com';
$password = 'xsmtpsib-48ca37ca656ae425d4d767fa79711602f386d44ad029679da504ef831297dc8f-6rJTShXMYPQaEO5R';

echo "Testing connection to $host:$port...\n";

$socket = fsockopen($host, $port, $errno, $errstr, 10);
if (!$socket) {
    die("FAILED to open socket: $errstr ($errno)\n");
}

echo "Socket opened successfully. Reading response...\n";
echo fgets($socket);

fwrite($socket, "EHLO " . gethostname() . "\r\n");
echo fgets($socket);
while ($line = fgets($socket)) {
    echo $line;
    if (substr($line, 3, 1) == ' ') break;
}

fwrite($socket, "STARTTLS\r\n");
echo fgets($socket);

// Note: Real PHP scripts would use stream_socket_enable_crypto here, 
// but this is just to see if we can talk to the server at all.

echo "\nConnection test finished.\n";
fclose($socket);
