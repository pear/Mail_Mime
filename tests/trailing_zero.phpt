--TEST--
Fix a trailing "0" being lost when a long file name or header is split
--INI--
error_reporting=E_ALL
disable_functions=mb_substr,mb_strlen
--FILE--
<?php
require_once('Mail/mimePart.php');

// The value is cut into chunks, so it depends on the length whether
// the last chunk is a single "0"
$errors = 0;
for ($i = 70; $i <= 260; $i++) {
    $name = str_repeat('a', $i) . '0';

    $part = new Mail_mimePart('', array('content_type' => 'text/plain', 'filename' => $name));
    $res  = $part->encode();
    preg_match_all('/name\*(?:\d+\*)?=([^;\s]+)/', $res['headers']['Content-Type'], $m);
    if (implode('', $m[1]) !== "US-ASCII''" . $name) {
        $errors++;
    }

    // An unknown charset, so mbstring isn't used
    $res = Mail_mimePart::encodeHeaderValue("\xE4" . $name, 'ISO-8859-1', 'quoted-printable');
    preg_match_all('/=\?ISO-8859-1\?Q\?(.*?)\?=/', $res, $m);
    if (implode('', $m[1]) !== '=E4' . $name) {
        $errors++;
    }
}

echo $errors;
--EXPECT--
0
