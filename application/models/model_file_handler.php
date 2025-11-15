<?php

/**
 * Class model File Handler
 * o Create file handler instance
 * o Add line to file
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Paysa Traffic Email Report
 * @version 1.0
 * @since 8/16/2017
 */
class FileHandler {
    
    /**
     * Add rows to CSV file
     * 
     * @access static
     * @param array $content
     * @return void
     */
    static function writeCsvFile($file, array $content) {
        $f = fopen($file, 'a');

        foreach ($content as $value) {
            fputcsv($f, $value);
        }

        fclose($f);
    }
}
