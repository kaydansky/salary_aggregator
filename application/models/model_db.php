<?php

/**
 * Class model Db
 * o CRUD model for database operations
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Paysa Traffic Email Report
 * @version 1.0
 * @since 8/16/2017
 * @extends Pager
 */
class Db extends Pager {
    
    public $dbh;
    private $query;
    private $channelNames;

    /**
     * Class constructor
     * o Get databse queries from files
     * 
     * @param resource $dbh
     */
    public function __construct() {
        $this->dbh = $this->dbConnect();
        $this->query = include QUERIES_PATH . 'queries_db.php';
    }
    
    public function create(array $data) {
        if (!count($data)) {
            throw new Exception('No data supplied on Db::create().');
        }
        
        foreach ($data as $array) {
            if (!$this->fireTransaction($array)) {
                throw new Exception('MySQL error on Db::create().');
            }
        }
        
        return true;
    }
    
    public function fireTransaction($array) {
        try {
            $this->dbh->beginTransaction();
            
            $sth = $this->dbh->prepare($this->query[3]);
            $sth->execute(array('CompanyName' => $array['CompanyName']));

            if ($sth->rowCount()) {
                $data['CompanyID'] = $sth->fetch()['CompanyID'];
            }
            else {
                $sth = $this->dbh->prepare($this->query[4]);
                $sth->execute(array('CompanyName' => $array['CompanyName']));
                $data['CompanyID'] = $this->dbh->lastInsertId();
            }
            
            $sth = $this->dbh->prepare($this->query[5]);
            $sth->execute(array('JobName' => $array['JobName']));
            
            if ($sth->rowCount()) {
                $data['JobID'] = $sth->fetch()['JobID'];
                $sth = $this->dbh->prepare($this->query[6]);
                $sth->execute(array('JobID' => $data['JobID']));
                $data['JobTitleID'] = $sth->fetch()['JobTitleID'];
            }
            else {
                $sth = $this->dbh->prepare($this->query[7]);
                $sth->execute(array('JobName' => $array['JobName']));
                $data['JobID'] = $this->dbh->lastInsertId();
                $sth = $this->dbh->prepare($this->query[8]);
                $sth->execute(array('JobID' => $data['JobID'], 'JobTitle' => $array['JobName'] . ' Salary'));
                $data['JobTitleID'] = $this->dbh->lastInsertId();
            }
            
            $arrayCcompanyJob = array('CompanyID' => $data['CompanyID'], 'JobID' => $data['JobID']);
            $sth = $this->dbh->prepare($this->query[9]);
            $sth->execute($arrayCcompanyJob);
            
            if (!$sth->rowCount()) {
                $sth = $this->dbh->prepare($this->query[10]);
                $sth->execute($arrayCcompanyJob);
            }
            
            $sth = $this->dbh->prepare($this->query[11]);
            $sth->execute(array('JobTitleID' => $data['JobTitleID'], 'CompanyID' => $data['CompanyID'], 'WebsiteName' => $array['WebsiteName']));
            
            if ($sth->rowCount()) {
                $data['WebsiteID'] = $sth->fetch()['WebsiteID'];
                $sth = $this->dbh->prepare($this->query[12]);
                $sth->execute(array('Salary' => $array['Salary'], 'Url' => $array['Url'], 'DateStamp' => $array['DateStamp'], 'WebsiteID' => $data['WebsiteID']));
            }
            else {
                $sth = $this->dbh->prepare($this->query[13]);
                $sth->execute(array('JobTitleID' => $data['JobTitleID'], 'CompanyID' => $data['CompanyID'], 'WebsiteName' => $array['WebsiteName'], 'Salary' => $array['Salary'], 'Url' => $array['Url'], 'DateStamp' => $array['DateStamp']));
            }
            
            $this->dbh->commit();
        }
        catch (PDOException $ex) {
            $this->dbh->rollBack();
            Log::appLog($ex->getMessage());
            $_SESSION['message'] = 'Recording transaction failure: ' . $ex->getMessage();
            return false;
        }
        
        return true;
    }
    
    public function read($query, array $a = [], array $find = [], array $replace = []) {
        $data = $this->dbQuery($this->dbh, str_replace($find, $replace, $this->query[$query]), $a);

        return $data;
    }
    
    public function readPager($query, array $a = [], $queryTotal = 0, $find = '', $replace = '', $singlePage = false) {
        $data = $this->pager(str_replace($find, $replace, $this->query[$query]), $a, $singlePage, ($queryTotal ? str_replace($find, $replace, $this->query[$queryTotal]) : 0));

        return $data;
    }
    
    public function readTransaction(array $queries, array $find, array $replace) {
        $result = array();
        
        try {
            $this->dbh->beginTransaction();
            
            foreach ($queries as $range => $q) {
                $sth = $this->dbh->prepare(str_replace($find[$range], $replace[$range], $this->query[$q]));
                $sth->execute();
                
                foreach ($sth as $row) {
                    $result[$range][] = $row;
                }
            }
        }
        catch (PDOException $ex) {
            $this->dbh->rollBack();
            Log::appLog($ex->getMessage());
            $_SESSION['message'] = 'Recording transaction failure: ' . $ex->getMessage();
            return false;
        }

        return $result;
    }
    
    public function update($id) {
        return;
    }
    
    public function delete($id) {
        return;
    }
}
