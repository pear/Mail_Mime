--TEST--
Fold line breaks in header values
--INI--
error_reporting=E_ALL
--FILE--
<?php
require_once('Mail/mime.php');

$breaks = array("\r\n", "\n", "\r", "\r\n\r\n", "\r\n \r\n", "\n\r");
$errors = array();

class Mail_Mime_Test_String
{
    private $value;

    public function __construct($value)
    {
        $this->value = $value;
    }

    public function __toString()
    {
        return $this->value;
    }
}

function check($message, $label)
{
    global $errors;

    if (preg_match('/[\r\n]X-Injected/', $message) || preg_match('/\r(?!\n)|(?<!\r)\n/', $message)) {
        $errors[] = $label;
    }
}

foreach ($breaks as $idx => $break) {
    foreach (array(1, 100) as $len) {
        $value = str_repeat('a', $len) . $break . 'X-Injected: test';

        foreach (array('Subject', 'To', 'References', 'X-Test') as $name) {
            $mime = new Mail_mime();
            $mime->setTXTBody('test');
            check($mime->getMessage(null, null, array($name => $value)), "$name $idx $len");
        }

        // $file, $c_type, $name, $isfile, $encoding, $disposition, $charset, $language,
        // $location, $n_encoding, $f_encoding, $description, $h_charset, $add_headers
        $mime = new Mail_mime();
        $mime->addAttachment(
            'test', $value, $value, false, 'base64', 'attachment', 'UTF-8', '',
            $value, null, null, $value, null, array('X-Test' => $value)
        );
        check($mime->get(), "part $idx $len");
    }

    $mime = new Mail_mime(array('eol' => "\n"));
    $headers = $mime->txtHeaders(array('Subject' => new Mail_Mime_Test_String("a{$break}X-Injected: test")));
    if (preg_match('/[\r\n]X-Injected|\r|\n\n/', $headers)) {
        $errors[] = "object $idx";
    }

    foreach (array('base64', 'quoted-printable') as $encoding) {
        $part = new Mail_mimePart('', array(
            'filename'        => "\xE4",
            'name_encoding'   => $encoding,
            'headers_charset' => "x?Q?a?={$break}X-Injected: test",
        ));
        $res = $part->encode();
        check($res['headers']['Content-Type'], "charset $encoding $idx");
    }
}

// An address removed from between two line breaks
$header = Mail_mimePart::encodeHeader('To', "x <a@b.c>\r\n<a@b.c>\r\ny <a@b.c>");
if (preg_match('/\n\s*\n/', $header)) {
    $errors[] = 'empty line';
}

echo implode("\n", $errors) . "\n";

$mime = new Mail_mime();
echo $mime->txtHeaders(array('Subject' => "\r\ntest\r\n\tfolded\r\n"));
--EXPECT--
MIME-Version: 1.0
Subject: test
 folded
