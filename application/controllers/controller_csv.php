<?php

/**
 * Class controller Csv
 * o Parse CSV file
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Paysa Traffic Email Report
 * @version 1.0
 * @since 8/16/2017
 */

class Csv {

    public function getRowsCsv($file) {
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new Exception('File ' . $file['tmp_name'] . ' has not been uploaded on Csv::getRowsCsv().');
        }
        
        $rows = array();
        
        ini_set('auto_detect_line_endings', true);
        
        if (($handle = fopen($file['tmp_name'], 'r')) === false) {
            throw new Exception('Unable to read csv source on Csv::getRowsCsv().');
        }
        
        while (($line = fgetcsv($handle, 4096, ',')) !== false) {
            $rows[] = $line;
        }
        
        return $rows;
    }
    
    public function parseRows(array $a) {
        if (!count($a)) {
            throw new Exception('Empty array supplied on Csv::parseRows().');
        }
        
        $array = array();
//        $csvHeader = array_slice($a, 0, 1);
        
//        @unlink(ERRORS_CSV_FILE);
//        FileHandler::writeCsvFile(ERRORS_CSV_FILE, $csvHeader);
        unset($a[0]);
//        var_dump($a);exit;
        foreach ($a as $v) {
//            if (count($value) < 2) {
//                continue;
//            }
//
//            $filtered = array_map(function($item) { return $item ?: 0; }, $value);
//            $date = array_shift($filtered);
//            $day = array_shift($filtered);
//            unset($filtered[0], $filtered[1], $filtered[2], $filtered[3], $filtered[4]);
//            $metrics = array_map(function($item) { count($item) == 5 ?: array_pop($item); return $item; }, array_chunk($filtered, 6));
//
//            if (count($metrics) < 9) {
//                $this->integrityError(array($value), $date, $day);
//                continue;
//            }
            
//            if ($this->brokenMetrics($metrics, array($value), $date, $day)) {
//                continue;
//            }
            
            $array[] = array(
                'CompanyName' => $v[0],
                'JobName' => $v[1],
                'WebsiteName' => $v[2],
                'Salary' => intval($v[3]),
                'Url' => $v[4],
                'DateStamp' => $v[5]
            );
        }
//var_dump($array);exit;
        return $array;
    }
    
    public function removeEmpty($var) {
        return ($var !== null && $var !== false && $var !== '');
    }
    
    private function brokenMetrics($metrics, $value, $date, $day) {
        foreach ($metrics as $row) {
            if (count($row) < 5) {
                $this->integrityError($value, $date, $day);
                return true;
            }
        }
        
        return false;
    }
    
    private function integrityError($array, $date, $day) {
        FileHandler::writeCsvFile(ERRORS_CSV_FILE, $array);
        Log::appLog('CSV row: ' . $date . ', ' . $day . ' - CSV data integrity error. The row was not recorded.');
    }
}

