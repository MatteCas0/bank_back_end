<?php
class Database extends MySQLi{

    static protected $instance = null;
    public function __construct() {
       parent::__construct('my_mariadb', 'root', 'ciccio', 'bank');
    }
    static function instance(){
        if(self::$instance == null)
        {
            self::$instance = new Database();
        }
        return self::$instance;
    }
}

?>