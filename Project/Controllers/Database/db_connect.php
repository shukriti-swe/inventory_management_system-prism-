<?php
class DB_Connect {
    public $con;
    // constructor
    function __construct() {
        
    }

    // destructor
    function __destruct() {
        // $this->close();
    }

    // Connecting to database
    public function connect() {
        require_once 'dbconfig.php';
        // connecting to mysql
        // $con = mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('DB Cannot be Connecting');
        $con = mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('');
        // return database handler
        return $con;
    }

    // Closing database connection
    public function close() {
         mysqli_close();
    }

}

?>
