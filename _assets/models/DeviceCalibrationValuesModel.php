<?php
class DeviceCalibrationValuesModel{
    public $id;
    public $device_calibration_id;
    public $udm ;
    public $value;
    public $value_calibration;
    public $tolerance;
    public $status_param;
    public $date_added;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    public function add($device_calibration_id,$udm,$value,$value_calibration,$tolerance,$status_param){
        $query = 'INSERT INTO `dss_device_calibration_values`(
                                     `device_calibration_id`,
                                     `udm`,
                                     `value`,
                                     `value_calibration`,
                                     `tolerance`,
                                     `status_param`
                                    ) VALUES (?,?,?,?,?,?)';
        $params = [
            $device_calibration_id,
            $udm,
            $value,
            $value_calibration,
            $tolerance,
            $status_param
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    public function get_row($id){
        $query = 'SELECT * FROM `dss_device_calibration_values` WHERE `device_calibration_id`= ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }


}