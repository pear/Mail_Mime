--TEST--
Fix part content not being encoded when the encoding name is uppercase
--INI--
error_reporting=E_ALL
--FILE--
<?php
require_once('Mail/mime.php');

foreach (array('BASE64', 'Quoted-Printable') as $encoding) {
    $part = new Mail_mimePart("\xFFtest", array('encoding' => $encoding));
    $res  = $part->encode();
    echo $res['headers']['Content-Transfer-Encoding'] . ': ' . $res['body'] . "\n";
}

$mime = new Mail_mime();
$mime->addAttachment("\xFFtest", 'application/x-test', 'test', false, 'Base64');
var_dump(strpos($mime->get(), "\r\n\r\n/3Rlc3Q=\r\n") !== false);
--EXPECT--
base64: /3Rlc3Q=
quoted-printable: =FFtest
bool(true)
