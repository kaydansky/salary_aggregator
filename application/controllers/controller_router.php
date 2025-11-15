<?php

/**
 * Class controller Router
 * o Routes script regarding HTTP request
 * o Dispatch methods
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Salary Aggregator
 * @version 1.0
 * @since 11/8/2017
 */
class Router {
    
    /**
     * Main HTML template filename
     * 
     * @access public
     * @var string
     */
    public $templateMain = 'index.html';
    
    /**
     * Message HTML template filename
     * 
     * @access public
     * @var string
     */
    public $templateMessage = 'message.html';
    
    /**
     * Home page HTML template filename
     * 
     * @access public
     * @var string
     */
    public $templateHome = 'home.html';
    
    /**
     * Upload source CSV page HTML template filename
     * 
     * @access public
     * @var string
     */
    public $templateSource = 'source.html';
    
    public $wrapper;
    
    private $sourceCsvField = 'trafficDetails';
    private $sourceCsv;
    private $uri = array('');
    private $selectedMenu;
    private $csvRows = array();
    private $csvData = array();

    /**
     * Class constructor
     * 
     * @access public
     * @param void
     * @return void
     */
    public function __construct() {
        require_once MODELS_PATH . 'model_log.php';
        require_once MODELS_PATH . 'model_file_handler.php';
        require_once MODELS_PATH . 'model_wrapper.php';
        require_once MODELS_PATH . 'model_mysql_pdo.php';
        require_once MODELS_PATH . 'model_pager.php';
        
        $this->wrapper = new ModelWrapper;
        $this->parseUri();
        
        try {
            $this->fetchRequest();
        } 
        catch (Exception $ex) {
            Log::appLog($ex->getMessage());
        }
        
        $this->route();
        
        exit;
    }
    
    /**
     * URI parser
     * 
     * @access private
     * @return void
     * @throws Exception
     */
    private function parseUri() {
        $get = filter_input(INPUT_GET, 'uri', FILTER_SANITIZE_SPECIAL_CHARS);

        if (isset($get)) {
            $a = strval($get);
            $this->uri = explode('/', $a);
        }
        
        return;
    }
    
    private function fetchRequest() {
        if (isset($_FILES[$this->sourceCsvField])) {
            $this->sourceCsv = $_FILES[$this->sourceCsvField];
        }
    }
    
    private function route() {
        switch ($this->uri[0]) {
            default:
                require_once MODELS_PATH . 'model_db.php';
                require_once CONTROLLERS_PATH . 'controller_fetch.php';
                
                $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
                
                $this->selectedMenu = '{home}';
                $fetch = new ControllerFetch();
                
                if ($id) {
                    echo $fetch->getSalary($id);
                    exit;
                }
                
                $tree = $fetch->fetch();

                $content = $this->wrapper->renderContent($this->templateHome, array(
                    '{TREE}' => $tree
                    ));

                break;
            case 'source':
                $this->selectedMenu = '{source}';
                $content = $this->wrapper->renderContent($this->templateSource);
                break;
            case 'upload':
                require_once MODELS_PATH . 'model_db.php';
                require_once CONTROLLERS_PATH . 'controller_csv.php';
                
                $csv = new Csv();
                $db = new Db();
                
                try {
                    $this->csvRows = $csv->getRowsCsv($this->sourceCsv);
                }
                catch (Exception $ex) {
                    Log::appLog($ex->getMessage());
                    $_SESSION['message'] = $ex->getMessage();
                }
                
                try {
                    $this->csvData = $csv->parseRows($this->csvRows);
                }
                catch (Exception $ex) {
                    Log::appLog($ex->getMessage());
                    $_SESSION['message'] .= '<br>' . $ex->getMessage();
                }
                
                try {
                    $db->create($this->csvData);
                    $_SESSION['message'] .= 'Data was imported successfully';
                }
                catch (Exception $ex) {
                    Log::appLog($ex->getMessage());
                    $_SESSION['message'] .= '<br>' . $ex->getMessage();
                }

                header('location: /');
                exit;
                break;
        }
        
        $this->renderIndex($content);
    }
    
    /**
     * Compile main HTML template
     * 
     * @access public
     * @param object $wrapper
     * @param string $content
     * @return void
     */
    public function renderIndex($content) {   
        $this->wrapper->wrap($this->templateMain, array(
            '{CONTENT}' => $content,
            '{MESSAGE}' => $this->wrapper->renderMessage($this->templateMessage),
            $this->selectedMenu => 'selectedMenu'
            )
        );
    }
}
