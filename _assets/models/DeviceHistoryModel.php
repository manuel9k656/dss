<?php
class DeviceHistoryModel{
    public $id;
    public $device;
    public $field;
    public $old;
    public $new;
    public $staff_user_id;
    public $comment;
    public $date_added;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
    function add($device,$field,$old,$new,$staff_user_id,$comment) {
        $query = 'INSERT INTO
                    `dss_device_history`(
                        `device`,
                        `field`,
                        `old`,
                        `new`,
                        `staff_user_id`,
                        `comment`
                    ) VALUES (?,?,?,?,?,?);';

        $params = [
            $device,
            $field,
            $old,
            $new,
            $staff_user_id,
            $comment
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }




}