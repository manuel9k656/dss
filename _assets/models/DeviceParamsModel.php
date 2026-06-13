<?php
class DeviceParamsModel{
    public $id;
    public $device_id;
    public $value;
    public $udm;
    public $tolerance;
    public $date_added;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    public function add($device_id,$value,$udm,$tolerance){
        $query = 'INSERT INTO
                    `dss_device_params`(
                     `device_id`,
                     `value`,
                     `udm`,
                     `tolerance`
                     ) VALUES (?,?,?,?)';
        $params = [
            $device_id,
            $value,
            $udm,
            $tolerance

        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }
    function get_row($id){
        $query = 'SELECT
                    `id`,
                    `device_id`,
                    `value`,
                    `udm`,
                    `tolerance`,
                    `date_added`
                    FROM `dss_device_params` WHERE `device_id`= ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function delete_params($id) {
        $query = 'DELETE FROM `dss_device_params` WHERE `device_id` = ?;';
        $params = [
            $id
        ];
        return ($this->sql->delete($query,$params)) ? true : false ;
    }
    public function device_param_groups(){
        $query = 'SELECT
                    t1.`device_id`,
                    t2.`brand`,
                    t2.`model`,
                    t2.`description`
                    FROM
                    `dss_device_params`t1
                    LEFT JOIN `dss_devices` t2 ON t1.`device_id`=t2.`id`
                    GROUP BY t1.`device_id`;';
        return ($rs = $this->sql->select($query,array())) ? $rs : false ;
    }
}