--TEST--
Fix quotes being removed from a header with more than one quoted string
--INI--
error_reporting=E_ALL
--FILE--
<?php
require_once('Mail/mime.php');

$mime = new Mail_mime(array('head_charset' => 'UTF-8', 'head_encoding' => 'base64'));

$tests = array(
    'Subject' => array("\"\xC3\x89t\xC3\xA9\" et \"Hiver\"", "\"\xC3\x89t\xC3\xA9\""),
    'From'    => array("\"\xC3\x89\" \"A\" <a@example.com>", "\"\xC3\x89 \\\"A\\\"\" <a@example.com>"),
);

foreach ($tests as $name => $values) {
    foreach ($values as $value) {
        $headers = $mime->headers(array($name => $value), true);
        preg_match('/=\?UTF-8\?B\?(.*?)\?=/', $headers[$name], $m);
        echo $name . ': ' . base64_decode($m[1]) . "\n";
    }
}
--EXPECT--
Subject: "Été" et "Hiver"
Subject: Été
From: "É" "A"
From: É "A"
