--TEST--
Fix the preamble missing in multipart messages without attachments
--INI--
error_reporting=E_ALL
--FILE--
<?php
require_once('Mail/mime.php');

function test($text, $html, $image, $attachment)
{
    $mime = new Mail_mime(array('preamble' => 'PREAMBLE'));
    if ($text) {
        $mime->setTXTBody('text');
    }
    if ($html) {
        $mime->setHTMLBody('<img src="a.png">');
    }
    if ($image) {
        $mime->addHTMLImage('1', 'image/png', 'a.png', false);
    }
    if ($attachment) {
        $mime->addAttachment('1', 'image/png', 'b.png', false);
    }

    $body    = $mime->get();
    $headers = $mime->headers();
    $type    = explode(';', $headers['Content-Type']);

    echo $type[0] . ': ' . substr_count($body, 'PREAMBLE') . ' '
        . (strpos($body, "PREAMBLE\r\n\r\n--") === 0 ? 'TRUE' : 'FALSE') . "\n";
}

test(true, true, true, true);
test(true, true, false, false);
test(true, true, true, false);
test(false, true, true, false);
test(true, false, false, false);
--EXPECT--
multipart/mixed: 1 TRUE
multipart/alternative: 1 TRUE
multipart/alternative: 1 TRUE
multipart/related: 1 TRUE
text/plain: 0 FALSE
