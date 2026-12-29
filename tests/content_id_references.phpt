--TEST--
Fix cid: references in HTML when a domain is added to the Content-ID
--INI--
error_reporting=E_ALL
--FILE--
<?php
require_once('Mail/mime.php');

function check($mime, $message)
{
    preg_match_all('/Content-ID: <([^>]+)>/', $message, $ids);
    preg_match_all('/cid:([^"\')\s]+)/i', $mime->getHTMLBody(), $refs);
    var_dump($ids[1] === $refs[1]);
    return $ids[1];
}

// Content-ID specified by the user
$mime = new Mail_mime();
$mime->setFrom('user@example.com');
$mime->setHTMLBody('<img src="CID:logo"><p style="background: url(cid:logo2)">');
$mime->addHTMLImage('1', 'image/png', 'logo.png', false, 'logo');
$mime->addHTMLImage('2', 'image/png', 'logo2.png', false, 'logo2');
echo implode(' ', check($mime, $mime->getMessage())) . "\n";

// Content-ID that already has a domain
$mime = new Mail_mime();
$mime->setFrom('user@example.com');
$mime->setHTMLBody('<img src="cid:logo@example.org">');
$mime->addHTMLImage('1', 'image/png', 'logo.png', false, 'logo@example.org');
echo implode(' ', check($mime, $mime->getMessage())) . "\n";

// From header is known only after the first get() call
$mime = new Mail_mime();
$mime->setHTMLBody('<img src="logo.png">');
$mime->addHTMLImage('1', 'image/png', 'logo.png', false);
check($mime, $mime->getMessage(null, null, array('From' => 'user@example.com')));
check($mime, $mime->getMessage());
--EXPECT--
bool(true)
logo@example.com logo2@example.com
bool(true)
logo@example.org
bool(true)
bool(true)
