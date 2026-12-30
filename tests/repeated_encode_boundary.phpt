--TEST--
Fix a duplicated boundary when a multipart part is encoded again
--INI--
error_reporting=E_ALL
--FILE--
<?php
require_once('Mail/mime.php');

$part = new Mail_mimePart('', array('content_type' => 'multipart/digest'));
$part->addSubpart('test', array('content_type' => 'message/rfc822'));

$mime = new Mail_mime();
$mime->setTXTBody('test');
$mime->addAttachment($part);

for ($i = 0; $i < 3; $i++) {
    $body = $mime->get();
    preg_match('/multipart\/digest;(.*?)\r\n\r\n--(\S+)/s', $body, $m);
    var_dump($m[1] === "\r\n boundary=\"{$m[2]}\"");
}

$fh = fopen('php://memory', 'w+');
$mime->saveMessageBody($fh);
rewind($fh);
var_dump(preg_match_all('/boundary=/', stream_get_contents($fh), $m));
--EXPECT--
bool(true)
bool(true)
bool(true)
int(1)
