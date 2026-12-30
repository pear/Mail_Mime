--TEST--
Fix HTML attributes being broken by an image without a name
--INI--
error_reporting=E_ALL
--FILE--
<?php
require_once('Mail/mime.php');

$mime = new Mail_mime();
$mime->setHTMLBody('<a href="http://example.com/"><img src="cid:logo@example.com"></a><img src="a.png">');
$mime->addHTMLImage('1', 'image/png', '', false, 'logo@example.com');
$mime->addHTMLImage('2', 'image/png', 'a.png', false, 'a@example.com');
$mime->get();

echo $mime->getHTMLBody();
--EXPECT--
<a href="http://example.com/"><img src="cid:logo@example.com"></a><img src="cid:a@example.com">
