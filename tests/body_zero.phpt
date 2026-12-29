--TEST--
Fix the body or file name "0" being lost
--INI--
error_reporting=E_ALL
--FILE--
<?php
require_once('Mail/mime.php');

$mime = new Mail_mime();
$mime->setTXTBody('0');
var_dump($mime->get());

$fh = fopen('php://memory', 'w+');
$mime->saveMessageBody($fh);
rewind($fh);
var_dump(stream_get_contents($fh));

// an empty body still means there's no content
$part = new Mail_mimePart('');
$res = $part->encode();
var_dump($res['body']);

$part = new Mail_mimePart('0', array('disposition' => 'attachment', 'filename' => '0'));
$res  = $part->encode();
echo str_replace("\r\n", '', $res['headers']['Content-Disposition']);
--EXPECT--
string(1) "0"
string(1) "0"
string(0) ""
attachment; filename=0; size=1
