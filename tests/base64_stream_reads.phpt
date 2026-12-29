--TEST--
Fix corrupted base64 content when a file is read in small chunks
--INI--
error_reporting=E_ALL
--FILE--
<?php
require_once('Mail/mime.php');

// fread() on a userspace stream returns at most 8192 bytes at once
class Mail_Mime_Test_Stream
{
    public static $data;
    public $context;
    private $pos = 0;

    public function stream_open($path, $mode, $options, &$opened)
    {
        return true;
    }

    public function stream_read($count)
    {
        $result = substr(self::$data, $this->pos, $count);
        $this->pos += strlen($result);
        return $result;
    }

    public function stream_eof()
    {
        return $this->pos >= strlen(self::$data);
    }

    public function stream_stat()
    {
        return $this->url_stat('', 0);
    }

    public function url_stat($path, $flags)
    {
        return array_merge(stat(__FILE__), array('size' => strlen(self::$data)));
    }
}

stream_wrapper_register('mailmimetest', 'Mail_Mime_Test_Stream');

foreach (array(100, 8192, 20000, 57 * 9198, 57 * 9198 + 1, 1100000) as $size) {
    Mail_Mime_Test_Stream::$data = substr(str_repeat("0123456789\xFF", 110000), 0, $size);
    $part = new Mail_mimePart('', array(
            'body_file' => 'mailmimetest://test',
            'encoding'  => 'base64',
    ));
    $res = $part->encode();
    var_dump(rtrim($res['body']) === rtrim(chunk_split(base64_encode(Mail_Mime_Test_Stream::$data), 76, "\r\n")));
}
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
