<?php
class MaintenanceTypeModel{
    public $id;
    public $maintenance_type;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }


    public function get_rows(){
        $query = 'SELECT * FROM `dss_maintenance_type` ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_row($id){
        $query='SELECT `maintenance_type` FROM `dss_maintenance_type` WHERE `id` = ?';
        return ($rs = $this->sql->select($query,array($id))) ? $rs[0] : false ;
    }

}