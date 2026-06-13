<?php
class MaintenancePictureBeforeModel{
    public $id;
    public $order_id;
    public $name;
    public $status;
    public $date_added;
    public $staff_user_id ;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_pictures($order_id){
        $query = 'SELECT * FROM `dss_maintenance_picture_before` WHERE `order_id` = ?';
        $params = [
            $order_id
        ];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }


    function add($order_id,$staff_user_id){
        $query = 'INSERT INTO
                    `dss_maintenance_picture_before`(
                        `order_id`,
                        `staff_user_id`) VALUES (?,?)';
        $params = [
            $order_id,
            $staff_user_id
        ];
        return ($rs = $this->sql->insert($query,$params)) ? $rs : false ;
    }

    function update_name($name,$id){
        $query='UPDATE
                `dss_maintenance_picture_before` SET
                `name`=?
                WHERE `id`= ?';
        $params=[
            $name,
            $id
        ];
        return($this->sql->update($query,$params)) ? true : false ;
    }




}
