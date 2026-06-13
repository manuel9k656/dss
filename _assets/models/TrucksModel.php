<?php
class TrucksModel{
    public $id;
    public $id_local;
    public $description;
    public $type;
    public $responsable_id;
    public $model;
    public $trademark;
    public $serial_number;
    public $status;
    public $enrollment;
    public $comments;
    public $status_open;
    public $date_added;
    public $active;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query='SELECT
                t1. *,
                CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                t3.`truck_type`
                FROM `dss_trucks` t1
                LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                LEFT JOIN `dss_truck_type` t3 ON t1.`type` = t3.`id`
                Where t1.`active`=1;
                ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_rows_inactive(){
        $query='SELECT
                t1. *,
                CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                t3.`truck_type`
                FROM `dss_trucks` t1
                LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                LEFT JOIN `dss_truck_type` t3 ON t1.`type` = t3.`id`
                Where t1.`active`=0;
                ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_rows_card(){
        $query='SELECT
                    t1. *,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                    t3.`truck_type`,
                    GROUP_CONCAT(t4.`id`SEPARATOR \'-\') AS `order_truck`,
                    GROUP_CONCAT(t4.`type`SEPARATOR \'-\') AS `order_type`
                    FROM `dss_trucks` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                    LEFT JOIN `dss_truck_type` t3 ON t1.`type` = t3.`id`
                    LEFT JOIN `dss_order_trucks` t4 ON t1.`id`= t4.`truck_id` AND t4.`status` != 4
                    Where t1.`active`=1  GROUP by t1.id
                    ORDER BY `t1`.`id` ASC;
                ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_row($id){
        $query = 'SELECT
                        t1. *,
                        CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                        t3.`truck_type`
                        FROM `dss_trucks` t1
                        LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                        LEFT JOIN `dss_truck_type` t3 ON t1.`type` = t3.`id`
                        Where t1.`id` = ? LIMIT 1;
                            ';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }


    function add(){
        $query='INSERT INTO `dss_trucks`(
                            `id_local`,
                            `description`,
                            `type`,
                            `responsable_id`,
                            `model`,
                            `trademark`,
                            `serial_number`,
                            `enrollment`,
                            `comments`,
                            `date_added`)
                            VALUES (?,?,?,?,?,?,?,?,?,NOW())';
        $params = [
            $this->id_local,
            $this->description,
            $this->type,
            $this->responsable_id,
            $this->model,
            $this->trademark,
            $this->serial_number,
            $this->enrollment,
            $this->comments
        ];
        return ($this->sql->insert($query,$params)) ? true : false ;
    }


    function updatetruck(){
        $query='UPDATE
                `dss_trucks`
                SET
                `id_local`=?,
                `description`=?,
                `type`=?,
                `responsable_id`=?,
                `model`=?,
                `trademark`=?,
                `serial_number`=?,
                `enrollment`=?,
                `comments`=?
                WHERE `id` = ?;';
        $params = [
            $this->id_local,
            $this->description,
            $this->type,
            $this->responsable_id,
            $this->model,
            $this->trademark,
            $this->serial_number,
            $this->enrollment,
            $this->comments,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }


    function delete_order($id,$active){
        $query = 'UPDATE
                    `dss_trucks`
                    SET
                    `active` = ?
                    WHERE
                    `id` = ?
                    ;';
        $params = [
            $active,
            $id
        ];
        return ($this->sql->UPDATE($query,$params)) ? true : false ;
    }


    public function status_rep(){
        $query='UPDATE
                `dss_trucks`
                SET
                `status`="2"
                WHERE `id` =?;';
        $params=[
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    public function status_rep_betterment(){
        $query='UPDATE
                `dss_trucks`
                SET
                `status_open`="1"
                WHERE `id` =?;';
        $params=[
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }


    public function status_finish(){
        $query='UPDATE
                `dss_trucks`
                SET
                `status`="1",
                `status_open`="0"
                WHERE `id` =?;';
        $params=[
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

}
