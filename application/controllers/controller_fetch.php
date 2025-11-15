<?php

/**
 * Class controller Fetch
 * o Fetch from database
 * o Render view
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Salary Aggregator
 * @version 1.0
 * @since 8/16/2017
 * @extends Db
 */

class ControllerFetch extends Db {

    /**
     * Class constructor
     * o Declare ModelMysql class instance
     * 
     * @param object $wrapper
     */
    public function __construct() {
        parent::__construct();
    } 
    
    /**
     * Build Treeview tree
     * 
     * @access public
     * @uses Wrapper class
     * @return void
     */
    public function fetch() {
        $tree = '[';
        $data = $this->read(1);

        if (!$data['rows']) {
            return false;
        }
        
//        var_dump($this->data['data']);
//        exit;
        
        foreach ($data['data'] as $v) {
            $a[$v['CompanyName']][$v['CompanyJobID']] = $v['JobName'];
        }
        
//        var_dump($a);
//        exit;
        
        foreach ($a as $k => $v) {
            $node = '';
            $tree .= '{text:"' . $k . '",selectable:false,state:{expanded:false},';
            $tree .= 'nodes:[';
            
            foreach ($v as $key => $value) {
                $node .= '{text: "' . $value . '",id:"' . $key . '"},';
            }
            
            $tree .= trim($node, ',') . ']},';
        }
        
        return trim($tree, ',') . ']';
    }
    
    public function getSalary($id) {
        $res['CompanyName'] = 'NO DATA FOUND';
        $res['JobTitle'] = '';
        $res['rows'] = '';
        
        $data = $this->read(2, array('CompanyJobID' => $id));
        
        if (!$data['rows']) {
            return json_encode($res);
        }
        
//        var_dump($data['data']);
//        exit;
        
        foreach ($data['data'] as $v) {
            $a[$v['CompanyName']][$v['JobTitle']][$v['WebsiteName']] = array('Salary' => $v['Salary'], 'Url' => $v['Url'], 'DateStamp' => date('M d, Y', strtotime($v['DateStamp'])));
        }
        
//        print_r($a);
//        exit;

        $res['rows'] = '<table class="table table-striped table-hover" style="width:100%"><tr><th>Site</th><th>Salary</th><th>Last Updated</th></tr>';
        $k1 = array_keys($a);
        $res['CompanyName'] = '<b>' . $k1[0] . '</b>';
        $v1 = array_values($a);
        $k2 = array_keys($v1[0]);
        $res['JobTitle'] = '<i>' . $k2[0] . '</i>';
        $v2 = array_values($v1[0]);
        
//        var_dump($v2[0]);
//        exit;
            
        foreach ($v2[0] as $key => $value) {
            $res['rows'] .= '<tr><td><a href="' . $value['Url'] . '" target="_blank" title="View the website salary page">' . $key . '</a></td><td>$' . number_format($value['Salary']) . '</td><td>' . $value['DateStamp'] . '</td></tr>';
        }
        
        $res['rows'] .= '</table>';
        
        return json_encode($res);
    }
}
