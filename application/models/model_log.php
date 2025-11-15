<?php

/**
 * Class model Log
 * o Log exceptions
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @copyright (c) Lance Schneier
 * @package ReallyObjective
 * @version 1.0
 * @since 8/12/2017
 */
class Log {
    
    static function appLog($message) {
        $f = fopen(APP_LOG_FILE, 'a');
        fwrite($f, date('M d, Y H:i:s', time()) . ': ' . $message . "\r\n");
        fclose($f);
    }
}
