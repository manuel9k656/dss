<?php
class DeviceCalibrationModel{
    public $id;
    public $device_id;
    public $status;
    public $date_calibration;
    public $date_added;
    public $staff_user_id;
    public $type_verification_calibration;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    public function add(){
        $query = 'INSERT INTO `dss_device_calibration`(
                                     `device_id`,
                                     `status`,
                                     `date_calibration`,
                                     `staff_user_id`,
                                     `type_verification_calibration`
                                    ) VALUES (?,?,?,?,?)';
        $params = [
            $this->device_id,
            $this->status,
            $this->date_calibration,
            $this->staff_user_id,
            $this->type_verification_calibration
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    public function get_row($id){
        $query = 'SELECT 
                    t1.*,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`
                    FROM `dss_device_calibration` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`staff_user_id` = t2.`id`
                    WHERE t1.`device_id`= ? ORDER BY t1.`date_calibration` DESC';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    public function get_row_calibration($id){
        $query = 'SELECT 
                    t1.*,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                    t3.`description`,
                    t3.`brand`,
                    t3.`model`,
                    t3.`serial_number`,
                    t3.`UDM`,
                    t3.`location`,
                    t3.`calibration_frequency`,
                    t4.`type_name`
                    FROM `dss_device_calibration` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`staff_user_id` = t2.`id`
                    LEFT  JOIN `dss_devices`t3 ON t1.`device_id` = t3.`id`
                    LEFT  JOIN `dss_device_type`t4 ON t3.`type` = t4.`id`
                    WHERE t1.`id`= ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }

    function status_calibration($id){
        $query = 'UPDATE
                    `dss_device_calibration`
                    SET
                    `status` = 0
                    WHERE
                    `id` = ?
                    ';
        $params = [
            $id,
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }
}