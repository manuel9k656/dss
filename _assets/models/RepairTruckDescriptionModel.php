<?php
class RepairTruckDescriptionModel{
    public $id;
    public $repair_type_id;
    public $repair_type_description;




    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query = 'SELECT
                    t1. *,
                    t2.`repair_type`
                     FROM `dss_repair_truck_description` t1
                     LEFT JOIN `dss_repair_type` t2 ON t1.`repair_type_id`= t2.`id`
        ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_descriptions($repair_type_id){
        $query = 'SELECT * FROM `dss_repair_truck_description` WHERE `repair_type_id` = ?;';
        $params = [
            $repair_type_id
        ];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
}