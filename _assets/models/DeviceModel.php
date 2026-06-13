<?php
class DeviceModel{
    public $id;
    public $name;
    public $type;
    public $description;
    public $brand;
    public $model;
    public $serial_number;
    public $UDM;
    public $assigned;
    public $location;
    public $comment;
    public $comment_desac;
    public $calibration_frequency;
    public $status;
    public $type_verification;
    public $days_alert;
    public $date_added;
    public $sql;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
    function get_rows_active(){
        $query = 'SELECT
                 t1.* ,
                 t2.`type_name`,
                 IFNULL(MAX(t4.`date_calibration`),0)`date_calibration`,
                 IFNULL(MAX(t6.`date_calibration`),0)`date_pass`,
                 t5.`device_id` AS `params`
                 FROM `dss_devices` t1
                 LEFT JOIN `dss_device_type` t2 ON t1.`type` = t2.`id`
                 LEFT JOIN `dss_device_calibration` t4 ON t1.`id`=t4.`device_id`
                 LEFT JOIN `dss_device_params` t5 ON t1.`id`=t5.`device_id`
                 LEFT JOIN `dss_device_calibration` t6 ON t1.`id`=t6.`device_id` AND t6.`status`=1
                 WHERE t1.`status` = 1
                 GROUP By t1.`id`
        ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_rows_inactive(){
        $query = 'SELECT
        t1.* ,
        t2.`type_name`,
        IFNULL(MAX(t4.`date_calibration`),0)`date_calibration`,
        IFNULL(MAX(t6.`date_calibration`),0)`date_pass`,
        t5.`device_id` AS `params`
        FROM `dss_devices` t1
        LEFT JOIN `dss_device_type` t2 ON t1.`type` = t2.`id`
        LEFT JOIN `dss_device_calibration` t4 ON t1.`id`=t4.`device_id`
        LEFT JOIN `dss_device_params` t5 ON t1.`id`=t5.`device_id`
        LEFT JOIN `dss_device_calibration` t6 ON t1.`id`=t6.`device_id` AND t6.`status`=1
        WHERE t1.`status`  IN (0,2)
        GROUP By t1.`id`
        ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_row($id){
        $query = 'SELECT
                 t1.* ,
                 t2.`type_name`,
                 IFNULL(t4.`date_calibration`,0)`date_calibration`,
                 t5.`device_id` AS `params`
                 FROM `dss_devices` t1
                 LEFT JOIN `dss_device_type` t2 ON t1.`type` = t2.`id`
                 LEFT JOIN `dss_device_calibration` t4 ON t1.`id`=t4.`device_id`
                 LEFT JOIN `dss_device_params` t5 ON t1.`id`=t5.`device_id`
                 WHERE t1.`id`=? GROUP By t1.`id`
        ';
        $params = [
            $id
        ];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }

    public function add(){
        $query = 'INSERT INTO `dss_devices`(
                                     `type`,
                                     `description`,
                                     `brand`,
                                     `model`,
                                     `serial_number`,
                                     `UDM`,
                                     `assigned`,
                                     `location`,
                                     `comment`,
                                     `calibration_frequency`,
                                     `type_verification`,
                                     `days_alert`
                                    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)';
        $params = [
            $this->type,
            $this->description,
            $this->brand,
            $this->model,
            $this->serial_number,
            $this->UDM,
            $this->assigned,
            $this->location,
            $this->comment,
            $this->calibration_frequency,
            $this->type_verification,
            $this->days_alert
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }
    public function edit(){
        $query = 'UPDATE `dss_devices` SET
                    `type`=?,
                    `description`=?,
                    `brand`=?,
                    `model`=?,
                    `serial_number`=?,
                    `UDM`=?,
                    `assigned`=?,
                    `location`=?,
                    `calibration_frequency`=?,
                    `type_verification`=?,
                    `days_alert`=?
                    WHERE `id` =?';
        $params = [
            $this->type,
            $this->description,
            $this->brand,
            $this->model,
            $this->serial_number,
            $this->UDM,
            $this->assigned,
            $this->location,
            $this->calibration_frequency,
            $this->type_verification,
            $this->days_alert,
            $this->id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }
    public function inactive_device(){
        $query = 'UPDATE `dss_devices` SET
                    `status`=0,
                    `comment_desac`=?
                    WHERE `id` =?';
        $params = [
            $this->comment_desac,
            $this->id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }
    public function unsubscribe_device(){
        $query = 'UPDATE `dss_devices` SET
                    `status`=2,
                    `comment_desac`=?
                    WHERE `id` =?';
        $params = [
            $this->comment_desac,
            $this->id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }
    public function active_device(){
        $query = 'UPDATE `dss_devices` SET
                    `status`=1
                    WHERE `id` =?';
        $params = [
            $this->id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }



}