<?php
class DepartmentsModel{
    public $id;
    public $name;
    public $initials;
    public $date_updated;
    public $date_created;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query = 'SELECT
                 * FROM `dss_departments`
        ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

}