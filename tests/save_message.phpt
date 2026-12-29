--TEST--
Fix saveMessage() ignoring setContentType() and header parameters
--INI--
error_reporting=E_ALL
--FILE--
<?php
require_once('Mail/mime.php');

$file = __DIR__ . '/save_message.tmp';

function test($mime, $params = null)
{
    global $file;

    @unlink($file);
    $clone   = clone $mime;
    $result  = $mime->saveMessage($file, $params, array('Subject' => "t\xC3\xA4st"));
    $message = $clone->getMessage(null, $params, array('Subject' => "t\xC3\xA4st"));

    var_dump($result, file_get_contents($file) === $message);
    return $message;
}

$mime = new Mail_mime();
$mime->setTXTBody('test');
$mime->setContentType('text/plain', array('charset' => 'UTF-8', 'format' => 'flowed'));
echo test($mime) . "\n";

$mime = new Mail_mime();
$mime->setTXTBody('test');
echo test($mime, array('head_charset' => 'UTF-8', 'text_encoding' => 'base64')) . "\n";

$mime = new Mail_mime(array('boundary' => 'xxx'));
$mime->setTXTBody('test');
$mime->addAttachment('1', 'text/plain', 'test.txt', false);
$mime->setContentType('multipart/report', array('report-type' => 'delivery-status'));
test($mime);
--CLEAN--
<?php
    @unlink(__DIR__ . '/save_message.tmp');
--EXPECT--
bool(true)
bool(true)
MIME-Version: 1.0
Subject: =?ISO-8859-1?Q?t=C3=A4st?=
Content-Type: text/plain;
 charset=UTF-8;
 format=flowed
Content-Transfer-Encoding: quoted-printable

test
bool(true)
bool(true)
MIME-Version: 1.0
Subject: =?UTF-8?Q?t=C3=A4st?=
Content-Type: text/plain; charset=ISO-8859-1
Content-Transfer-Encoding: base64

dGVzdA==
bool(true)
bool(true)
